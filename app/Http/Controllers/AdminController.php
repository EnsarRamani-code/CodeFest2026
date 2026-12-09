<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\ReportStatusHistory;
use App\Models\ResolutionClaim;
use App\Models\ShopOrder;
use App\Models\User;
use App\Models\CreditTransaction;
use App\Models\ActivityLog;
use App\Models\SupportChangeRequest;
use App\Models\WorkStatusUpdate;
use App\Services\AccountDeletionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.index', [
            'users' => User::query()->orderByDesc('is_superadmin')->orderByDesc('is_admin')->orderBy('name')->get(),
            'adminCount' => User::where('is_admin', true)->orWhere('is_superadmin', true)->count(),
            'canManageAdmins' => auth()->user()->is_superadmin,
            'pendingReports' => Report::with('reporter')->where('review_status', 'pending')->latest()->get(),
            'pendingClaims' => ResolutionClaim::with(['report', 'user'])->where('status', 'pending')->latest()->get(),
            'pendingOrders' => ShopOrder::with(['user', 'item'])->where('status', 'requested')->latest()->get(),
            'pendingWorkUpdates' => WorkStatusUpdate::with(['report', 'submitter'])->where('review_status', 'pending')->latest()->get(),
            'staleResolvedCount' => $this->staleResolvedReports(now()->subDays(10))->count(),
        ]);
    }

    public function cleanupResolvedReports(Request $request)
    {
        abort_unless($request->user()->hasAdminAccess(), 403);
        $cutoff = now()->subDays(10);
        $deleted = DB::transaction(function () use ($cutoff) {
            $reports = $this->staleResolvedReports($cutoff)
                ->with(['workUpdates', 'resolutionClaims'])
                ->lockForUpdate()
                ->get();

            $paths = $reports->flatMap(function (Report $report) {
                return collect([$report->image_path])
                    ->merge($report->workUpdates->pluck('image_path'))
                    ->merge($report->resolutionClaims->pluck('photo_path'));
            })->filter(fn ($path) => is_string($path) && $path !== '' && !str_contains($path, '://') && !str_starts_with($path, '/') && !str_contains($path, '..'))->unique()->values()->all();

            foreach ($reports as $report) {
                $report->delete();
            }

            return ['count' => $reports->count(), 'paths' => $paths];
        });

        if ($deleted['paths'] !== []) {
            Storage::disk('public')->delete($deleted['paths']);
        }

        return back()->with('success', $deleted['count']
            ? "Deleted {$deleted['count']} resolved reports with no updates in the last 10 days. Their attached photos and related status records were removed; activity logs were retained."
            : 'There are no resolved reports eligible for cleanup.');
    }

    private function staleResolvedReports($cutoff)
    {
        return Report::query()
            ->where('review_status', 'approved')
            ->whereRaw('LOWER(TRIM(status)) IN (?, ?, ?, ?)', ['resolved', 'finished', 'completed', 'done'])
            ->where('updated_at', '<=', $cutoff)
            ->whereDoesntHave('statusHistory', fn ($query) => $query->where('created_at', '>', $cutoff));
    }

    public function updateUser(Request $request, User $user)
    {
        abort_if($user->is_superadmin && !$request->user()->is_superadmin, 403);
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'location' => ['nullable', 'string', 'max:160'],
        ]);
        $user->forceFill($validated)->save();

        return back()->with('success', $user->name.' account details updated.');
    }

    public function editUser(Request $request, User $user)
    {
        abort_if($user->is_superadmin && !$request->user()->is_superadmin, 403);

        return view('admin.users.edit', compact('user'));
    }

    public function updateRole(Request $request, User $user)
    {
        abort_unless($request->user()->is_superadmin, 403);
        abort_if($user->is_superadmin, 422, 'The superadmin account is protected.');
        $validated = $request->validate(['is_admin' => ['required', 'boolean']]);
        $user->forceFill(['is_admin' => (bool) $validated['is_admin'], 'is_support_agent' => false, 'is_work_admin' => false])->save();

        return redirect()->route('admin.dashboard', [], 303)->with('success', $user->is_admin
            ? $user->name.' is now a community admin.'
            : $user->name.' is now a community member.');
    }

    public function updateSupportAgentRole(Request $request, User $user)
    {
        abort_unless($request->user()->is_superadmin, 403);
        abort_if($user->is_superadmin, 422, 'The superadmin account cannot be a support agent.');
        $validated = $request->validate(['is_support_agent' => ['required', 'boolean']]);
        $supportAgent = (bool) $validated['is_support_agent'];
        $user->forceFill(['is_support_agent' => $supportAgent, 'is_admin' => $supportAgent ? false : $user->is_admin, 'is_work_admin' => $supportAgent ? false : $user->is_work_admin])->save();

        return back()->with('success', $supportAgent
            ? $user->name.' is now a support agent.'
            : $user->name.' is no longer a support agent.');
    }

    public function supportRequests()
    {
        abort_unless(auth()->user()->hasAdminAccess(), 403);

        return view('admin.support-requests', [
            'requests' => SupportChangeRequest::with(['supportAgent', 'targetUser', 'reviewer'])->latest()->paginate(40),
        ]);
    }

    public function approveSupportRequest(SupportChangeRequest $supportRequest)
    {
        abort_unless(auth()->user()->hasAdminAccess(), 403);
        $result = DB::transaction(function () use ($supportRequest) {
            $change = SupportChangeRequest::lockForUpdate()->findOrFail($supportRequest->id);
            if ($change->status !== 'accepted' || !in_array($change->field, ['name', 'email', 'location'], true)) {
                return 'This request is not ready for approval.';
            }

            $target = $change->target_user_id ? User::lockForUpdate()->find($change->target_user_id) : null;
            if (!$target) {
                $change->forceFill(['status' => 'rejected', 'reviewed_by' => auth()->id(), 'reviewed_at' => now(), 'review_note' => 'The account no longer exists.'])->save();
                return 'The account no longer exists, so the request was closed.';
            }
            if ((string) ($target->{$change->field} ?? '') !== (string) ($change->old_value ?? '')) {
                $change->forceFill(['status' => 'rejected', 'reviewed_by' => auth()->id(), 'reviewed_at' => now(), 'review_note' => 'The account field changed after this request was created.'])->save();
                return 'The account has changed since this request was made, so it was closed without applying it.';
            }
            if ($change->field === 'email' && User::where('email', $change->new_value)->where('id', '!=', $target->id)->exists()) {
                $change->forceFill(['status' => 'rejected', 'reviewed_by' => auth()->id(), 'reviewed_at' => now(), 'review_note' => 'That email address is already used by another account.'])->save();
                return 'The requested email is already in use, so the request was declined.';
            }

            $target->forceFill([$change->field => $change->new_value])->save();
            $change->forceFill(['status' => 'approved', 'reviewed_by' => auth()->id(), 'reviewed_at' => now(), 'review_note' => null])->save();

            return 'The account update was approved and applied.';
        });

        return back()->with('success', $result);
    }

    public function rejectSupportRequest(Request $request, SupportChangeRequest $supportRequest)
    {
        abort_unless($request->user()->hasAdminAccess(), 403);
        $validated = $request->validate(['review_note' => ['nullable', 'string', 'max:500']]);
        DB::transaction(function () use ($supportRequest, $request, $validated) {
            $change = SupportChangeRequest::lockForUpdate()->findOrFail($supportRequest->id);
            abort_unless($change->status === 'accepted', 422, 'Only requests accepted by the account owner can be reviewed.');
            $change->forceFill(['status' => 'rejected', 'reviewed_by' => $request->user()->id, 'reviewed_at' => now(), 'review_note' => $validated['review_note'] ?? 'Declined by an admin.'])->save();
        });

        return back()->with('success', 'The support request was declined.');
    }

    public function deleteUser(User $user, AccountDeletionService $deletion)
    {
        abort_unless(auth()->user()->is_superadmin, 403);
        abort_if($user->is_superadmin, 422, 'Superadmin accounts are protected.');

        $name = $user->name;
        $deletion->delete($user);

        return redirect()->route('admin.dashboard', [], 303)
            ->with('success', $name.' account removed. Published reports remain on the map without their name.');
    }
    public function approveReport(Report $report)
    {
        $awarded = DB::transaction(function () use ($report) {
            $locked = Report::lockForUpdate()->findOrFail($report->id);
            if ($locked->review_status !== 'pending') return false;
            $locked->forceFill(['review_status' => 'approved', 'status' => 'Reported', 'reviewed_by' => auth()->id(), 'reviewed_at' => now(), 'moderation_note' => null])->save();
            ReportStatusHistory::create(['report_id' => $locked->id, 'status' => $locked->status, 'created_at' => now()]);
            if ($locked->user_id) $this->awardCredits($locked->user_id, 'report_approval', $locked->id, 'Report approved by a moderator');
            return true;
        });

        return back()->with('success', $awarded ? 'Report approved and published. The reporter earned 10 credits.' : 'That report has already been reviewed.');
    }

    public function rejectReport(Request $request, Report $report)
    {
        $validated = $request->validate(['moderation_note' => ['required', 'string', 'max:500']]);
        $rejected = DB::transaction(function () use ($report, $validated) {
            $locked = Report::lockForUpdate()->findOrFail($report->id);
            if ($locked->review_status !== 'pending') return false;
            $locked->forceFill(['review_status' => 'rejected', 'reviewed_by' => auth()->id(), 'reviewed_at' => now(), 'moderation_note' => $validated['moderation_note']])->save();
            return true;
        });

        return back()->with('success', $rejected ? 'Report declined. It will not appear on the community map.' : 'That report has already been reviewed.');
    }

    public function approveResolution(ResolutionClaim $claim)
    {
        $approved = DB::transaction(function () use ($claim) {
            $lockedClaim = ResolutionClaim::lockForUpdate()->findOrFail($claim->id);
            $report = Report::lockForUpdate()->findOrFail($lockedClaim->report_id);
            if ($lockedClaim->status !== 'pending' || $report->review_status !== 'approved' || $report->status === 'Resolved') return false;

            $lockedClaim->forceFill(['status' => 'approved', 'reviewed_by' => auth()->id(), 'reviewed_at' => now(), 'moderation_note' => null])->save();
            $report->forceFill(['status' => 'Resolved'])->save();
            ReportStatusHistory::create(['report_id' => $report->id, 'status' => 'Resolved', 'created_at' => now()]);
            $this->awardCredits($lockedClaim->user_id, 'resolution_approval', $lockedClaim->id, 'Resolution verified by a moderator');
            ResolutionClaim::where('report_id', $report->id)->where('status', 'pending')->where('id', '!=', $lockedClaim->id)->get()->each(function (ResolutionClaim $pending) {
                $pending->forceFill(['status' => 'rejected', 'reviewed_by' => auth()->id(), 'reviewed_at' => now(), 'moderation_note' => 'Another resolution suggestion was verified for this issue.'])->save();
            });
            return true;
        });

        return back()->with('success', $approved ? 'Resolution confirmed. The report is marked resolved and the neighbor earned 10 credits.' : 'This issue or suggestion has already been reviewed.');
    }

    public function rejectResolution(Request $request, ResolutionClaim $claim)
    {
        $validated = $request->validate(['moderation_note' => ['required', 'string', 'max:500']]);
        $rejected = DB::transaction(function () use ($claim, $validated) {
            $locked = ResolutionClaim::lockForUpdate()->findOrFail($claim->id);
            if ($locked->status !== 'pending') return false;
            $locked->forceFill(['status' => 'rejected', 'reviewed_by' => auth()->id(), 'reviewed_at' => now(), 'moderation_note' => $validated['moderation_note']])->save();
            return true;
        });

        return back()->with('success', $rejected ? 'Resolution suggestion declined.' : 'That suggestion has already been reviewed.');
    }

    public function fulfillOrder(ShopOrder $order)
    {
        $fulfilled = DB::transaction(function () use ($order) {
            $locked = ShopOrder::lockForUpdate()->findOrFail($order->id);
            if ($locked->status !== 'requested') return false;
            $locked->forceFill(['status' => 'fulfilled', 'reviewed_by' => auth()->id(), 'reviewed_at' => now()])->save();
            return true;
        });
        return back()->with('success', $fulfilled ? 'Reward request marked as fulfilled.' : 'That request has already been reviewed.');
    }

    public function rejectOrder(ShopOrder $order)
    {
        $refunded = DB::transaction(function () use ($order) {
            $locked = ShopOrder::lockForUpdate()->findOrFail($order->id);
            if ($locked->status !== 'requested') return false;
            $user = User::lockForUpdate()->findOrFail($locked->user_id);
            $user->credit_balance += $locked->credits_spent;
            $user->save();
            CreditTransaction::create([
                'user_id' => $user->id, 'amount' => $locked->credits_spent, 'balance_after' => $user->credit_balance,
                'source_type' => 'shop_refund', 'source_id' => $locked->id, 'description' => 'Credits returned for a declined reward request',
            ]);
            $locked->forceFill(['status' => 'rejected', 'reviewed_by' => auth()->id(), 'reviewed_at' => now()])->save();
            return true;
        });
        return back()->with('success', $refunded ? 'Reward request declined and credits returned.' : 'That request has already been reviewed.');
    }

    public function updateWorkAdministratorRole(Request $request, User $user)
    {
        abort_unless($request->user()->is_superadmin, 403);
        abort_if($user->is_superadmin, 422, 'The superadmin account is protected.');
        $validated = $request->validate(['is_work_admin' => ['required', 'boolean']]);
        $workAdmin = (bool) $validated['is_work_admin'];
        $user->forceFill([
            'is_work_admin' => $workAdmin,
            'is_admin' => $workAdmin ? false : $user->is_admin,
            'is_support_agent' => $workAdmin ? false : $user->is_support_agent,
        ])->save();

        return back()->with('success', $workAdmin
            ? $user->name.' is now a work administrator.'
            : $user->name.' is no longer a work administrator.');
    }

    public function approveWorkUpdate(WorkStatusUpdate $workUpdate)
    {
        $approved = DB::transaction(function () use ($workUpdate) {
            $update = WorkStatusUpdate::query()->lockForUpdate()->findOrFail($workUpdate->id);
            $report = Report::query()->lockForUpdate()->findOrFail($update->report_id);
            if ($update->review_status !== 'pending' || $report->review_status !== 'approved' || $report->status === 'Resolved') return false;

            $report->forceFill(['status' => $update->status])->save();
            ReportStatusHistory::create(['report_id' => $report->id, 'status' => $update->status, 'created_at' => now()]);
            $update->forceFill(['review_status' => 'approved', 'reviewed_by' => auth()->id(), 'reviewed_at' => now()])->save();
            WorkStatusUpdate::query()->where('report_id', $report->id)->where('review_status', 'pending')->where('id', '!=', $update->id)->update([
                'review_status' => 'rejected', 'reviewed_by' => auth()->id(), 'reviewed_at' => now(), 'review_note' => 'Another update changed this report first.', 'updated_at' => now(),
            ]);

            return true;
        });

        return back()->with('success', $approved ? 'Photo verified. The report status and its timeline have been updated.' : 'This work update can no longer be approved.');
    }

    public function rejectWorkUpdate(Request $request, WorkStatusUpdate $workUpdate)
    {
        $validated = $request->validate(['review_note' => ['required', 'string', 'max:500']]);
        $rejected = DB::transaction(function () use ($request, $workUpdate, $validated) {
            $update = WorkStatusUpdate::query()->lockForUpdate()->findOrFail($workUpdate->id);
            if ($update->review_status !== 'pending') return false;
            $update->forceFill(['review_status' => 'rejected', 'reviewed_by' => $request->user()->id, 'reviewed_at' => now(), 'review_note' => $validated['review_note']])->save();

            return true;
        });

        return back()->with('success', $rejected ? 'Work update declined.' : 'This work update has already been reviewed.');
    }

    private function awardCredits(int $userId, string $sourceType, int $sourceId, string $description): void
    {
        if (CreditTransaction::where('source_type', $sourceType)->where('source_id', $sourceId)->where('user_id', $userId)->exists()) return;
        $user = User::lockForUpdate()->find($userId);
        if (!$user) return;
        $user->credit_balance += 10;
        $user->save();
        CreditTransaction::create([
            'user_id' => $user->id, 'amount' => 10, 'balance_after' => $user->credit_balance,
            'source_type' => $sourceType, 'source_id' => $sourceId, 'description' => $description,
        ]);
    }
}
