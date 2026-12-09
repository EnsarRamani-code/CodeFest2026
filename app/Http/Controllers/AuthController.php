<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\ActivityLogger;
use App\Notifications\TwoFactorLoginCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function loginForm()
    {
        return view('auth.login');
    }

    public function registerForm()
    {
        return view('auth.register');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate(['email' => ['required', 'email'], 'password' => ['required', 'string']]);
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $user = $request->user();
            if (! $user->hasVerifiedEmail()) {
                $request->session()->regenerate();
                $this->recordSuccessfulLogin($request, $user);
                try {
                    $user->sendEmailVerificationNotification();
                } catch (\Throwable $exception) {
                    report($exception);

                    return redirect()->route('verification.notice')->with('verification-mail-error', true);
                }

                return redirect()->route('verification.notice')->with('verification-mail-sent', true);
            }

            if ($user->email_two_factor_enabled) {
                Auth::logout();
                $request->session()->regenerate();
                $this->clearTwoFactorChallenge($request);
                $request->session()->put([
                    'two_factor_user_id' => $user->id,
                    'two_factor_remember' => $request->boolean('remember'),
                ]);
                try {
                    $this->sendTwoFactorCode($request, $user);
                } catch (\Throwable $exception) {
                    report($exception);
                    $this->clearTwoFactorChallenge($request);

                    return back()->withErrors(['email' => 'We could not email your sign-in code. Check your email settings or try again.'])->onlyInput('email');
                }

                return redirect()->route('two-factor.challenge');
            }

            return $this->finishLogin($request, $user, $request->boolean('remember'));
        }

        ActivityLogger::record('login.failed', User::where('email', $credentials['email'])->first(), ['email' => $credentials['email']], null);

        return back()->withErrors(['email' => 'Those sign-in details did not match an account.'])->onlyInput('email');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'location' => ['nullable', 'string', 'max:160'],
            'location_tracking_enabled' => ['required', 'boolean'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90', 'required_with:longitude'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180', 'required_with:latitude'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'location' => $validated['location'] ?? null,
            'location_tracking_enabled' => (bool) $validated['location_tracking_enabled'],
            'password' => Hash::make($validated['password']),
        ]);
        $firstAccount = User::query()->orderBy('id')->first();
        if ($firstAccount && ! $firstAccount->is_superadmin && ! User::where('is_superadmin', true)->exists()) {
            $firstAccount->forceFill(['is_admin' => true, 'is_superadmin' => true])->save();
        }
        Auth::login($user);
        $request->session()->regenerate();
        $geoLocation = $user->location_tracking_enabled && isset($validated['latitude'], $validated['longitude'])
            ? $validated['latitude'].','.$validated['longitude']
            : null;
        $creationLog = ActivityLogger::record('account.created', $user, ['name' => $user->name, 'email' => $user->email], $user->id, $geoLocation);
        $loginLog = ActivityLogger::record('login.succeeded', $user, null, $user->id, $geoLocation);
        if ($user->location_tracking_enabled && ! $geoLocation) {
            $request->session()->put('login_location_log_id', $loginLog->id);
            $request->session()->put('account_creation_location_log_id', $creationLog->id);
        }

        try {
            $user->sendEmailVerificationNotification();

            return redirect()->route('verification.notice')->with('verification-mail-sent', true);
        } catch (\Throwable $exception) {
            report($exception);

            return redirect()->route('verification.notice')->with('verification-mail-error', true);
        }
    }

    private function finishLogin(Request $request, User $user, bool $remember = false)
    {
        Auth::login($user, $remember);
        $request->session()->regenerate();
        $this->recordSuccessfulLogin($request, $user);

        return redirect()->route('map');
    }

    private function recordSuccessfulLogin(Request $request, User $user): void
    {
        $loginLog = ActivityLogger::record('login.succeeded', $user);
        if ($user->location_tracking_enabled) {
            $request->session()->put('login_location_log_id', $loginLog->id);
        }
    }

    private function sendTwoFactorCode(Request $request, User $user): void
    {
        $code = (string) random_int(0, 999999);
        $code = str_pad($code, 6, '0', STR_PAD_LEFT);
        $request->session()->put([
            'two_factor_code_hash' => Hash::make($code),
            'two_factor_expires_at' => now()->addMinutes(10)->timestamp,
            'two_factor_sent_at' => now()->timestamp,
            'two_factor_attempts' => 0,
        ]);
        $user->notify(new TwoFactorLoginCode($code));
    }

    private function clearTwoFactorChallenge(Request $request): void
    {
        $request->session()->forget([
            'two_factor_user_id', 'two_factor_remember', 'two_factor_code_hash',
            'two_factor_expires_at', 'two_factor_sent_at', 'two_factor_attempts',
        ]);
    }

    public function logout(Request $request)
    {
        ActivityLogger::record('logout', $request->user());
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
