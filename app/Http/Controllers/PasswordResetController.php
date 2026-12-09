<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\PasswordChangeAuditor;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;

class PasswordResetController extends Controller
{
    public function requestForm()
    {
        return view('auth.passwords.email');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => ['required', 'email']]);
        $user = User::query()->where('email', $request->input('email'))->first();
        if ($user) {
            PasswordChangeAuditor::record($request, $user, 'account.password_reset_requested');
        }
        try {
            $status = Password::sendResetLink($request->only('email'));
        } catch (\Throwable $exception) {
            if ($user) {
                Password::broker()->getRepository()->delete($user);
            }
            report($exception);

            return back()->withErrors(['email' => 'The reset email could not be delivered. Please try again later.']);
        }

        return back()->with($status === Password::RESET_LINK_SENT ? 'status' : 'reset-error', __($status));
    }

    public function resetForm(Request $request, string $token)
    {
        return view('auth.passwords.reset', ['token' => $token, 'email' => $request->query('email')]);
    }

    public function reset(Request $request)
    {
        $validated = $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', PasswordRule::min(8)],
        ]);

        $status = Password::reset($validated, function (User $user, string $password) use ($request) {
            $user->forceFill(['password' => Hash::make($password), 'remember_token' => Str::random(60)])->save();
            event(new PasswordReset($user));
            PasswordChangeAuditor::record($request, $user, 'account.password_reset');
        });

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('success', __($status))
            : back()->withInput($request->only('email'))->withErrors(['email' => __($status)]);
    }
}
