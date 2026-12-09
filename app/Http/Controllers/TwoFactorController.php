<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Notifications\TwoFactorLoginCode;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class TwoFactorController extends Controller
{
    public function show(Request $request)
    {
        $user = $this->pendingUser($request);
        if (! $user || ! $request->session()->has('two_factor_code_hash')) {
            $this->clearChallenge($request);

            return redirect()->route('login')->withErrors(['email' => 'Sign in again to request a new verification code.']);
        }
        if ((int) $request->session()->get('two_factor_expires_at', 0) < now()->timestamp) {
            $this->clearChallenge($request);

            return redirect()->route('login')->withErrors(['email' => 'That sign-in code expired. Sign in again to get a new one.']);
        }

        return view('auth.two-factor', ['maskedEmail' => $this->maskEmail($user->email)]);
    }

    public function verify(Request $request)
    {
        $user = $this->pendingUser($request);
        if (! $user || ! $request->session()->has('two_factor_code_hash')) {
            $this->clearChallenge($request);

            return redirect()->route('login')->withErrors(['email' => 'Sign in again to request a new verification code.']);
        }
        if ((int) $request->session()->get('two_factor_expires_at', 0) < now()->timestamp) {
            $this->clearChallenge($request);

            return redirect()->route('login')->withErrors(['email' => 'That sign-in code expired. Sign in again to get a new one.']);
        }

        $validated = $request->validate(['code' => ['required', 'digits:6']]);
        if (! Hash::check($validated['code'], (string) $request->session()->get('two_factor_code_hash'))) {
            $attempts = (int) $request->session()->get('two_factor_attempts', 0) + 1;
            $request->session()->put('two_factor_attempts', $attempts);
            ActivityLogger::record('login.two_factor_failed', $user, ['attempt' => $attempts], $user->id);
            if ($attempts >= 5) {
                $this->clearChallenge($request);

                return redirect()->route('login')->withErrors(['email' => 'Too many incorrect codes. Sign in again to restart.']);
            }

            return back()->withErrors(['code' => 'That code does not match. You have '.(5 - $attempts).' attempt(s) left.'])->withInput();
        }

        if (! $user->hasVerifiedEmail() || ! $user->email_two_factor_enabled) {
            $this->clearChallenge($request);

            return redirect()->route('login')->withErrors(['email' => 'Your security settings changed. Sign in again.']);
        }

        $remember = (bool) $request->session()->get('two_factor_remember');
        $this->clearChallenge($request);
        Auth::login($user, $remember);
        $request->session()->regenerate();
        $loginLog = ActivityLogger::record('login.succeeded', $user);
        if ($user->location_tracking_enabled) {
            $request->session()->put('login_location_log_id', $loginLog->id);
        }

        return redirect()->route('map');
    }

    public function resend(Request $request)
    {
        $user = $this->pendingUser($request);
        if (! $user || ! $user->hasVerifiedEmail() || ! $user->email_two_factor_enabled) {
            $this->clearChallenge($request);

            return redirect()->route('login')->withErrors(['email' => 'Sign in again to request a new verification code.']);
        }
        if (now()->timestamp - (int) $request->session()->get('two_factor_sent_at', 0) < 60) {
            return back()->withErrors(['code' => 'Wait one minute before requesting another code.']);
        }

        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        try {
            $user->notify(new TwoFactorLoginCode($code));
        } catch (\Throwable $exception) {
            report($exception);

            return back()->withErrors(['code' => 'We could not email a new code. Check your mail settings and try again.']);
        }
        $request->session()->put([
            'two_factor_code_hash' => Hash::make($code),
            'two_factor_expires_at' => now()->addMinutes(10)->timestamp,
            'two_factor_sent_at' => now()->timestamp,
            'two_factor_attempts' => 0,
        ]);

        return back()->with('code-resent', true);
    }

    private function pendingUser(Request $request): ?User
    {
        return User::query()->find($request->session()->get('two_factor_user_id'));
    }

    private function clearChallenge(Request $request): void
    {
        $request->session()->forget([
            'two_factor_user_id', 'two_factor_remember', 'two_factor_code_hash',
            'two_factor_expires_at', 'two_factor_sent_at', 'two_factor_attempts',
        ]);
    }

    private function maskEmail(string $email): string
    {
        [$name, $domain] = array_pad(explode('@', $email, 2), 2, '');

        return mb_substr($name, 0, 1).str_repeat('•', max(2, mb_strlen($name) - 1)).'@'.$domain;
    }
}
