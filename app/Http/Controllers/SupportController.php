<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\CreditTransaction;
use App\Models\Report;
use App\Models\ReportStatusHistory;
use App\Models\ResolutionClaim;
use App\Models\ShopOrder;
use App\Models\SupportChangeRequest;
use App\Models\SupportTicket;
use App\Models\SupportTicketMessage;
use App\Models\SupportPasswordChangeRequest;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SupportController extends Controller
{
    public function index(Request $request)
    {
        abort_unless($request->user()->hasSupportAccess(), 403);
        $userTerm = trim((string) $request->query('user_q', ''));
        $users = User::query()->where('is_admin', false)->where('is_superadmin', false)->where('is_support_agent', false)
            ->when($userTerm !== '', fn ($query) => $query->where(function ($query) use ($userTerm) {
                $query->where('name', 'like', '%'.$userTerm.'%')
                    ->orWhere('email', 'like', '%'.$userTerm.'%')
                    ->orWhere('location', 'like', '%'.$userTerm.'%');
            }))->orderBy('name')->limit(100)->get();

        $target = $request->filled('user')
            ? User::query()->where('is_admin', false)->where('is_superadmin', false)->where('is_support_agent', false)->find((int) $request->query('user'))
            : null;
        $logs = null;
        if ($target) {
            $reportIds = Report::where('user_id', $target->id)->pluck('id');
            $claimIds = ResolutionClaim::where('user_id', $target->id)->pluck('id');
            $orderIds = ShopOrder::where('user_id', $target->id)->pluck('id');
            $creditIds = CreditTransaction::where('user_id', $target->id)->pluck('id');
            $supportRequestIds = SupportChangeRequest::where('target_user_id', $target->id)->pluck('id');
            $logs = ActivityLog::query()->where(function ($query) use ($target, $reportIds, $claimIds, $orderIds, $creditIds, $supportRequestIds) {
                $query->where('actor_user_id', $target->id)
                    ->orWhere(function ($query) use ($target) {
                        $query->where('subject_type', 'users')->where('subject_id', $target->id);
                    });
                if ($reportIds->isNotEmpty()) {
                    $query->orWhere(fn ($query) => $query->where('subject_type', 'reports')->whereIn('subject_id', $reportIds));
                    $historyIds = ReportStatusHistory::whereIn('report_id', $reportIds)->pluck('id');
                    if ($historyIds->isNotEmpty()) {
                        $query->orWhere(fn ($query) => $query->where('subject_type', 'report_status_histories')->whereIn('subject_id', $historyIds));
                    }
                }
                if ($claimIds->isNotEmpty()) {
                    $query->orWhere(fn ($query) => $query->where('subject_type', 'resolution_claims')->whereIn('subject_id', $claimIds));
                }
                if ($orderIds->isNotEmpty()) {
                    $query->orWhere(fn ($query) => $query->where('subject_type', 'shop_orders')->whereIn('subject_id', $orderIds));
                }
                if ($creditIds->isNotEmpty()) {
                    $query->orWhere(fn ($query) => $query->where('subject_type', 'credit_transactions')->whereIn('subject_id', $creditIds));
                }
                if ($supportRequestIds->isNotEmpty()) {
                    $query->orWhere(fn ($query) => $query->where('subject_type', 'support_change_requests')->whereIn('subject_id', $supportRequestIds));
                }
            })->latest()->paginate(50)->withQueryString();
        }

        $requestQuery = SupportChangeRequest::with(['targetUser', 'supportAgent', 'reviewer'])
            ->when(!$request->user()->is_superadmin, fn ($query) => $query->where('support_agent_id', $request->user()->id))
            ->when($target, fn ($query) => $query->where('target_user_id', $target->id))
            ->latest();

        $ticketStatus = (string) $request->query('ticket_status', 'open');
        if (!in_array($ticketStatus, ['all', 'open', 'in_progress', 'answered', 'closed'], true)) {
            $ticketStatus = 'open';
        }
        $ticketWindow = (string) $request->query('ticket_window', '24h');
        if (!in_array($ticketWindow, ['24h', 'all'], true)) {
            $ticketWindow = '24h';
        }
        $ticketsQuery = SupportTicket::with(['user', 'reviewer', 'messages'])->latest();
        if ($ticketStatus !== 'all') {
            $ticketsQuery->where('status', $ticketStatus);
        }
        if ($ticketWindow === '24h') {
            $ticketsQuery->where('created_at', '>=', now()->subDay());
        }
        $tickets = $ticketsQuery->paginate(30, ['*'], 'tickets_page')->withQueryString();
        $alertEvents = [
            'account.password_changed_after_support_recommendation',
            'account.password_changed',
            'account.password_reset',
            'account.password_reset_requested',
        ];
        $securityAlerts = ActivityLog::query()->with('actor')->whereIn('event', $alertEvents)->latest('created_at')->limit(250)->get()
            ->filter(fn ($log) => (bool) ($log->changes['security_alert'] ?? false))->take(25)->values();
        $securityAlertUserIds = ActivityLog::query()->whereIn('event', $alertEvents)
            ->whereIn('actor_user_id', $tickets->getCollection()->pluck('user_id')->filter()->unique())
            ->latest('created_at')->get()
            ->filter(fn ($log) => (bool) ($log->changes['security_alert'] ?? false))
            ->pluck('actor_user_id')->filter()->unique()->flip();
        $tickets->getCollection()->each(fn ($ticket) => $ticket->setAttribute('has_security_alert', $securityAlertUserIds->has($ticket->user_id)));

        return view('support.index', [
            'users' => $users,
            'target' => $target,
            'userTerm' => $userTerm,
            'logs' => $logs,
            'securityAlerts' => $securityAlerts,
            'changeRequests' => $requestQuery->limit(50)->get(),
            'tickets' => $tickets,
            'ticketStatus' => $ticketStatus,
            'ticketWindow' => $ticketWindow,
        ]);
    }

    public function reviewTicket(Request $request, SupportTicket $ticket)
    {
        abort_unless($request->user()->hasSupportAccess(), 403);
        $ticket = \Illuminate\Support\Facades\DB::transaction(function () use ($ticket, $request) {
            $locked = SupportTicket::query()->lockForUpdate()->findOrFail($ticket->id);
            if ($locked->claimed_by && (int) $locked->claimed_by !== (int) $request->user()->id && $locked->status === 'in_progress') {
                $reviewerName = User::find($locked->claimed_by)?->name ?? 'another support agent';
                abort(409, 'This review is already being handled by '.$reviewerName.'.');
            }
            if ($locked->status !== 'closed') {
                $locked->forceFill(['status' => 'in_progress', 'claimed_by' => $request->user()->id, 'claimed_at' => now()])->save();
            }
            return $locked;
        });

        $user = $ticket->user;
        $allLogs = $user ? $this->accountLogs($user)->get() : collect();
        $accessLocations = $allLogs->filter(fn ($log) => in_array($log->event, ['account.created', 'login.succeeded'], true) && filled($log->geo_location));
        $securityAlerts = $allLogs->filter(fn ($log) => in_array($log->event, [
            'account.password_changed_after_support_recommendation',
            'account.password_changed',
            'account.password_reset',
            'account.password_reset_requested',
        ], true) && ($log->changes['security_alert'] ?? false));
        $reportLocations = $user
            ? Report::query()->where('user_id', $user->id)->whereNotNull('latitude')->whereNotNull('longitude')->latest()->get()
            : collect();
        $logs = $allLogs;
        $filter = (string) $request->query('history', 'all');
        $allowed = ['all', 'login', 'location', 'account', 'report', 'credits', 'other'];
        if (!in_array($filter, $allowed, true)) $filter = 'all';
        $logs = $logs->filter(function ($log) use ($filter) {
            return match ($filter) {
                'login' => str_contains($log->event, 'login'),
                'location' => (bool) $log->geo_location,
                'account' => $log->subject_type === 'users' || str_starts_with($log->event, 'account.'),
                'report' => in_array($log->subject_type, ['reports', 'report_status_histories'], true),
                'credits' => in_array($log->subject_type, ['credit_transactions', 'shop_orders'], true),
                'other' => !str_contains($log->event, 'login') && !$log->geo_location && $log->subject_type !== 'users' && !in_array($log->subject_type, ['reports', 'report_status_histories', 'credit_transactions', 'shop_orders'], true),
                default => true,
            };
        });
        return view('support.review', [
            'ticket' => $ticket->load(['user', 'reviewer', 'messages.user']),
            'logs' => $logs,
            'accessLocations' => $accessLocations,
            'securityAlerts' => $securityAlerts,
            'reportLocations' => $reportLocations,
            'pinnedLogs' => $ticket->pins()->where('reviewer_id', $request->user()->id)->with('activityLog')->get()->pluck('activityLog')->filter(),
            'historyFilter' => $filter,
        ]);
    }

    private function accountLogs(User $target)
    {
        $reportIds = Report::where('user_id', $target->id)->pluck('id');
        $claimIds = ResolutionClaim::where('user_id', $target->id)->pluck('id');
        $orderIds = ShopOrder::where('user_id', $target->id)->pluck('id');
        $creditIds = CreditTransaction::where('user_id', $target->id)->pluck('id');
        return ActivityLog::query()->where(function ($query) use ($target, $reportIds, $claimIds, $orderIds, $creditIds) {
            $query->where('actor_user_id', $target->id)->orWhere(fn ($q) => $q->where('subject_type', 'users')->where('subject_id', $target->id));
            foreach ([['reports', $reportIds], ['resolution_claims', $claimIds], ['shop_orders', $orderIds], ['credit_transactions', $creditIds]] as [$type, $ids]) {
                if ($ids->isNotEmpty()) $query->orWhere(fn ($q) => $q->where('subject_type', $type)->whereIn('subject_id', $ids));
            }
        })->latest();
    }

    public function replyTicket(Request $request, SupportTicket $ticket)
    {
        abort_unless($request->user()->hasSupportAccess(), 403);
        abort_unless($ticket->claimed_by === $request->user()->id && $ticket->status === 'in_progress', 409, 'Claim this review before replying.');
        $validated = $request->validate(['message' => ['required', 'string', 'max:5000'], 'status' => ['required', Rule::in(['in_progress', 'answered', 'closed'])]]);
        SupportTicketMessage::create(['support_ticket_id' => $ticket->id, 'user_id' => $request->user()->id, 'message' => trim($validated['message'])]);
        $ticket->forceFill(['status' => $validated['status'], 'support_reply' => trim($validated['message']), 'replied_by' => $request->user()->id, 'replied_at' => now()])->save();
        return redirect()->route('support.tickets.review', $ticket)->with('success', 'Your message has been added to the conversation.');
    }

    public function togglePin(Request $request, SupportTicket $ticket, ActivityLog $activityLog)
    {
        abort_unless($request->user()->hasSupportAccess(), 403);
        abort_unless($ticket->user, 404);
        abort_unless($ticket->claimed_by === $request->user()->id && $ticket->status === 'in_progress', 409);
        abort_unless($this->accountLogs($ticket->user)->whereKey($activityLog->id)->exists(), 404);
        $pin = $ticket->pins()->where('activity_log_id', $activityLog->id)->where('reviewer_id', $request->user()->id)->first();
        if ($pin) $pin->delete(); else $ticket->pins()->create(['activity_log_id' => $activityLog->id, 'reviewer_id' => $request->user()->id]);
        return back()->with('success', $pin ? 'Pin removed.' : 'Activity pinned to this review.');
    }

    public function replyAsAccountHolder(Request $request, SupportTicket $ticket)
    {
        abort_unless((int) $ticket->user_id === (int) $request->user()->id, 403);
        abort_unless($ticket->status !== 'closed', 422, 'This conversation is closed.');
        $validated = $request->validate(['message' => ['required', 'string', 'max:5000']]);
        SupportTicketMessage::create(['support_ticket_id' => $ticket->id, 'user_id' => $request->user()->id, 'message' => trim($validated['message'])]);
        $ticket->forceFill(['status' => 'open'])->save();
        return back()->with('success', 'Your message was sent to support.');
    }

    public function recommendPasswordChange(Request $request, SupportTicket $ticket)
    {
        abort_unless($request->user()->hasSupportAccess(), 403);
        abort_unless((int) $ticket->claimed_by === (int) $request->user()->id && $ticket->status === 'in_progress', 409, 'Claim this review before recommending a password change.');
        abort_unless($ticket->user, 404);
        $existingRequest = SupportPasswordChangeRequest::query()
            ->where('support_ticket_id', $ticket->id)
            ->where('target_user_id', $ticket->user->id)
            ->where('status', 'pending')->exists();
        if ($existingRequest) {
            return back()->with('success', 'A password-change recommendation is already waiting for this account holder.');
        }

        SupportPasswordChangeRequest::create([
            'support_ticket_id' => $ticket->id,
            'support_agent_id' => $request->user()->id,
            'target_user_id' => $ticket->user->id,
            'status' => 'pending',
        ]);
        SupportTicketMessage::create([
            'support_ticket_id' => $ticket->id,
            'user_id' => $request->user()->id,
            'message' => 'After reviewing your request, I recommend that you change your password. Open Account settings to choose and set a new password yourself. Support cannot see or choose your password.',
        ]);

        return back()->with('success', 'Password-change recommendation sent. The account holder will choose and set their own password in Account settings.');
    }

    public function createTicketChangeRequest(Request $request, SupportTicket $ticket)
    {
        abort_unless($request->user()->hasSupportAccess(), 403);
        abort_unless((int) $ticket->claimed_by === (int) $request->user()->id && $ticket->status === 'in_progress', 409, 'Claim this review before proposing an account change.');
        $user = $ticket->user;
        abort_unless($user && !$user->is_admin && !$user->is_superadmin && !$user->is_support_agent, 404);

        $field = $request->input('field');
        $rules = [
            'name' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email', 'max:255'],
            'location' => ['nullable', 'string', 'max:160'],
        ];
        $request->validate(['field' => ['required', Rule::in(array_keys($rules))], 'new_value' => $rules[$field] ?? ['required']]);
        if ($field === 'email') {
            $request->validate(['new_value' => [Rule::unique('users', 'email')->ignore($user->id)]]);
        }

        $newValue = trim((string) $request->input('new_value'));
        $oldValue = (string) ($user->{$field} ?? '');
        if ($newValue === $oldValue) {
            return back()->withErrors(['new_value' => 'The proposed value must be different from the current value.'])->withInput();
        }
        SupportChangeRequest::create([
            'support_agent_id' => $request->user()->id,
            'target_user_id' => $user->id,
            'field' => $field,
            'old_value' => $oldValue,
            'new_value' => $newValue,
            'status' => 'pending',
        ]);
        SupportTicketMessage::create([
            'support_ticket_id' => $ticket->id,
            'user_id' => $request->user()->id,
            'message' => 'I reviewed your request and suggested changing your '.ucfirst($field).'. Please review and accept or decline this proposal in Account settings. No change is made unless you accept it and an admin approves it.',
        ]);

        return back()->with('success', 'Change proposal sent. The account holder must accept it before an admin can apply it.');
    }

    public function createChangeRequest(Request $request, User $user)
    {
        abort_unless($request->user()->hasSupportAccess(), 403);
        abort_if($user->is_admin || $user->is_superadmin || $user->is_support_agent, 404);
        $field = $request->input('field');
        abort_unless(in_array($field, ['name', 'email', 'location'], true), 422, 'That account field cannot be changed through support.');
        $rules = ['name' => ['required', 'string', 'max:80'], 'email' => ['required', 'email', 'max:255'], 'location' => ['nullable', 'string', 'max:160']];
        $validated = $request->validate(['field' => ['required', Rule::in(array_keys($rules))], 'new_value' => $rules[$field]]);
        $newValue = trim((string) ($validated['new_value'] ?? ''));
        $oldValue = (string) ($user->{$field} ?? '');
        abort_if($newValue === $oldValue, 422, 'The proposed value must be different from the current value.');
        if ($field === 'email') {
            $request->validate(['new_value' => [Rule::unique('users', 'email')->ignore($user->id)]]);
        }

        SupportChangeRequest::create([
            'support_agent_id' => $request->user()->id,
            'target_user_id' => $user->id,
            'field' => $field,
            'old_value' => $oldValue,
            'new_value' => $newValue,
            'status' => 'pending',
        ]);

        return redirect()->route('support.index', ['user' => $user->id])->with('success', 'Change request sent to '.$user->name.' for approval.');
    }
}
