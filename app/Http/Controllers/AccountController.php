<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\SupportChangeRequest;
use App\Models\SupportTicket;
use App\Models\SupportPasswordChangeRequest;
use App\Models\ActivityLog;
use App\Services\AccountDeletionService;
use App\Services\ActivityLogger;
use App\Services\PasswordChangeAuditor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Str;

class AccountController extends Controller
{
    public function index(Request $request)
    {
        return view('account.settings', [
            'user' => $request->user(),
            'supportChangeRequests' => SupportChangeRequest::with('supportAgent')->where('target_user_id', $request->user()->id)->latest()->get(),
            'supportPasswordChangeRequests' => SupportPasswordChangeRequest::with(['supportAgent', 'ticket'])->where('target_user_id', $request->user()->id)->where('status', 'pending')->latest()->get(),
            'supportTickets' => SupportTicket::with(['messages.user'])->where('user_id', $request->user()->id)->latest()->limit(30)->get(),
            'emailTwoFactorEnabled' => (bool) $request->user()->email_two_factor_enabled,
        ]);
    }

    public function contactSupport(Request $request)
    {
        $validated = $request->validate([
            'subject' => ['required', 'string', 'max:140'],
            'category' => ['required', Rule::in(['account', 'report', 'credits', 'technical', 'other'])],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ]);
        $ticket = SupportTicket::create($validated + ['user_id' => $request->user()->id, 'status' => 'open']);
        $ticket->messages()->create(['user_id' => $request->user()->id, 'message' => $validated['message']]);

        return back()->with('success', 'Your support request was sent. You can follow its status below.');
    }

    public function respondSupportChange(Request $request, SupportChangeRequest $supportRequest)
    {
        abort_unless((int) $supportRequest->target_user_id === (int) $request->user()->id, 403);
        abort_unless($supportRequest->status === 'pending', 422, 'This request has already been answered.');
        $validated = $request->validate(['response' => ['required', Rule::in(['accepted', 'denied'])]]);
        $updates = ['status' => $validated['response'], 'owner_responded_at' => now()];
        if ($validated['response'] === 'accepted') {
            abort_unless(in_array($supportRequest->field, ['name', 'email', 'location'], true), 422, 'This field cannot be changed through support.');
            $fieldRules = [
                'name' => ['required', 'string', 'max:80'],
                'email' => ['required', 'email', 'max:255'],
                'location' => ['required', 'string', 'max:160'],
            ];
            $custom = trim((string) $request->validate(['custom_value' => $fieldRules[$supportRequest->field]])['custom_value']);
            if ($supportRequest->field === 'email') {
                $request->validate(['custom_value' => [Rule::unique('users', 'email')->ignore($request->user()->id)]]);
            }
            if ($custom === (string) $supportRequest->old_value) {
                return back()->withErrors(['custom_value' => 'Choose a value that differs from the current account value.'])->withInput();
            }
            $updates['new_value'] = $custom;
        }
        $supportRequest->forceFill($updates)->save();

        return back()->with('success', $validated['response'] === 'accepted'
            ? 'Your chosen change was accepted and is now waiting for admin review.'
            : 'You declined the change request. No account change was made.');
    }

    public function respondSupportPasswordChange(Request $request, SupportPasswordChangeRequest $passwordRequest)
    {
        abort_unless((int) $passwordRequest->target_user_id === (int) $request->user()->id, 403);
        abort_unless($passwordRequest->status === 'pending', 422, 'This password recommendation has already been answered.');
        $validated = $request->validate(['response' => ['required', Rule::in(['accepted', 'declined'])]]);

        if ($validated['response'] === 'accepted') {
            $password = $request->validate(['password' => ['required', 'confirmed', Password::min(8)]])['password'];
            $user = $request->user();
            $user->forceFill(['password' => Hash::make($password), 'remember_token' => Str::random(60)])->save();
            PasswordChangeAuditor::record($request, $user, 'account.password_changed_after_support_recommendation');
            $request->session()->regenerate();
            if ($passwordRequest->ticket) {
                $passwordRequest->ticket->messages()->create([
                    'user_id' => $user->id,
                    'message' => 'The account holder chose and set a new password in Account settings. The password itself is private and is not included in this conversation.',
                ]);
            }
        }

        $passwordRequest->forceFill([
            'status' => $validated['response'] === 'accepted' ? 'completed' : 'declined',
            'responded_at' => now(),
        ])->save();

        return back()->with('success', $validated['response'] === 'accepted'
            ? 'Your new password has been set. Support cannot see it.'
            : 'You dismissed the password-change recommendation.');
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'location' => ['nullable', 'string', 'max:160'],
            'location_tracking_enabled' => ['required', 'boolean'],
            'current_password' => ['required', 'current_password'],
        ]);

        $emailChanged = mb_strtolower($validated['email']) !== mb_strtolower($user->email);
        $user->forceFill([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'location' => $validated['location'] ?? null,
            'location_tracking_enabled' => (bool) $validated['location_tracking_enabled'],
            'email_verified_at' => $emailChanged ? null : $user->email_verified_at,
        ])->save();

        if ($emailChanged) {
            try {
                $user->sendEmailVerificationNotification();
            } catch (\Throwable $exception) {
                report($exception);

                return redirect()->route('verification.notice')->with('verification-mail-error', true);
            }

            return redirect()->route('verification.notice')->with('verification-mail-sent', true);
        }

        return back()->with('success', 'Your account details have been updated.');
    }

    public function updateEmailTwoFactor(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'enabled' => ['required', 'boolean'],
        ]);
        $user = $request->user();
        $enabled = (bool) $validated['enabled'];
        if ($enabled && ! $user->hasVerifiedEmail()) {
            return back()->withErrors(['enabled' => 'Verify your email address before enabling email two-factor authentication.']);
        }

        $before = (bool) $user->email_two_factor_enabled;
        $user->forceFill(['email_two_factor_enabled' => $enabled])->save();
        if ($before !== $enabled) {
            ActivityLogger::record('account.email_two_factor_updated', $user, ['enabled' => $enabled], $user->id);
        }

        return back()->with('success', $enabled
            ? 'Email two-factor authentication is on. We will email a one-time code for every sign-in.'
            : 'Email two-factor authentication is off.');
    }

    public function recordLoginLocation(Request $request)
    {
        $logId = $request->session()->pull('login_location_log_id');
        $creationLogId = $request->session()->pull('account_creation_location_log_id');
        abort_unless($request->user()->location_tracking_enabled && ($logId || $creationLogId), 403);
        if ($request->boolean('skip')) {
            return response()->noContent();
        }

        $validated = $request->validate([
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
        ]);

        $geoLocation = $validated['latitude'].','.$validated['longitude'];
        if ($logId) {
            ActivityLog::query()->whereKey($logId)->where('actor_user_id', $request->user()->id)
                ->where('event', 'login.succeeded')->firstOrFail()->forceFill(['geo_location' => $geoLocation])->save();
        }
        if ($creationLogId) {
            ActivityLog::query()->whereKey($creationLogId)->where('actor_user_id', $request->user()->id)
                ->where('subject_type', 'users')->where('subject_id', $request->user()->id)
                ->where('event', 'account.created')->firstOrFail()->forceFill(['geo_location' => $geoLocation])->save();
        }

        return response()->noContent();
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $request->user()->forceFill(['password' => Hash::make($validated['password'])])->save();
        PasswordChangeAuditor::record($request, $request->user(), 'account.password_changed');
        $request->session()->regenerate();

        return back()->with('success', 'Your password has been changed.');
    }

    public function destroy(Request $request, AccountDeletionService $deletion)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'confirm_delete' => ['accepted'],
        ]);

        if ($request->user()->is_superadmin) {
            return back()->withErrors(['account' => 'The protected superadmin account cannot be deleted here.'])->withInput();
        }

        $deletion->delete($request->user());
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Your account has been deleted. Your published reports remain on the map without your name.');
    }
}
