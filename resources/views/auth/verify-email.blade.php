<!DOCTYPE html>
<html lang="en">

    <head>
        <script>
            (function() {
                try {
                    var saved = localStorage.getItem('fixmyblock-theme');
                    document.documentElement.dataset.theme = saved || (matchMedia('(prefers-color-scheme: dark)').matches ?
                        'dark' : 'light')
                } catch (e) {
                    document.documentElement.dataset.theme = 'light'
                }
            })();
        </script>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#f6f7f5">
        <title>Verify your email · FixMyBlock</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link
            href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap"
            rel="stylesheet">
        <link rel="stylesheet" href="{{ asset('css/dashboard.css?v=20261119-report-before-after') }}">
    </head>

    <body class="auth-page"><a class="skip-link" href="#auth-main">Skip to email verification</a>
        <main class="auth-shell" id="auth-main">
            <a class="brand auth-brand" href="{{ route('home') }}"><span class="brand-mark"
                    aria-hidden="true">⌖</span><span class="brand-name">fixmy<span>block</span></span></a>
            <section class="auth-card email-security-card" aria-labelledby="verify-title">
                <p class="eyebrow">ONE LAST STEP</p>
                <h1 id="verify-title">Verify your email</h1>
                <p class="auth-intro">We sent a secure verification link to
                    <strong>{{ auth()->user()->email }}</strong>. Open it to activate your account and access reports.
                </p>
                @if (session('verification-mail-sent'))
                    <div class="success-banner" role="status">Verification email sent. Check your inbox and spam
                        folder.</div>
                @endif
                @if (session('verification-mail-error'))
                    <div class="form-alert" role="alert">We could not send the email right now. Check the app’s email
                        delivery settings, then try again.</div>
                @endif
                @if ($errors->any())
                    <div class="form-alert" role="alert">{{ $errors->first() }}</div>
                @endif
                <form method="POST" action="{{ route('verification.send') }}" class="email-security-actions">
                    @csrf<button class="primary-button" type="submit">Send a new verification link <span
                            aria-hidden="true">→</span></button></form>
                <p class="field-hint">The verification link expires for security. You can request another link here.</p>
                <form method="POST" action="{{ route('logout') }}" class="email-security-actions">@csrf<button
                        class="secondary-small-button" type="submit">Sign out</button></form>
            </section>
            <p class="auth-note">Your email is used for sign-in and account security.</p>
        </main>@include('partials.login-location-capture')
        <script src="{{ asset('js/theme.js?v=20261119-draggable-settings') }}" defer></script>
    </body>

</html>
