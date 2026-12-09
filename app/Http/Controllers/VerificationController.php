<?php

namespace App\Http\Controllers;

use App\Services\ActivityLogger;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;

class VerificationController extends Controller
{
    public function notice(Request $request)
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->route('map');
        }

        return view('auth.verify-email');
    }

    public function verify(EmailVerificationRequest $request)
    {
        if (! $request->user()->hasVerifiedEmail()) {
            $request->fulfill();
            ActivityLogger::record('email.verified', $request->user(), ['email_verified_at' => now()->toIso8601String()]);
        }

        return redirect()->route('map')->with('success', 'Email verified. You can now use your FixMyBlock account.');
    }

    public function resend(Request $request)
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->route('map');
        }

        try {
            $request->user()->sendEmailVerificationNotification();
        } catch (\Throwable $exception) {
            report($exception);

            return back()->with('verification-mail-error', true);
        }

        return back()->with('verification-mail-sent', true);
    }
}
