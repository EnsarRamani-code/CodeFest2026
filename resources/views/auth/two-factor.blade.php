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
        <title>Sign-in verification · FixMyBlock</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link
            href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap"
            rel="stylesheet">
        <link rel="stylesheet" href="{{ asset('css/dashboard.css?v=20261119-report-before-after') }}">
    </head>

    <body class="auth-page"><a class="skip-link" href="#auth-main">Skip to sign-in verification</a>
        <main class="auth-shell" id="auth-main">
            <a class="brand auth-brand" href="{{ route('home') }}"><span class="brand-mark"
                    aria-hidden="true">⌖</span><span class="brand-name">fixmy<span>block</span></span></a>
            <section class="auth-card email-security-card" aria-labelledby="two-factor-title">
                <p class="eyebrow">TWO-STEP SIGN-IN</p>
                <h1 id="two-factor-title">Check your email</h1>
                <p class="auth-intro">Enter the six-digit code we sent to <strong>{{ $maskedEmail }}</strong>. It
                    expires in 10 minutes.</p>
                @if (session('code-resent'))
                    <div class="success-banner" role="status">A new sign-in code was sent.</div>
                @endif
                @if ($errors->any())
                    <div class="form-alert" role="alert">{{ $errors->first() }}</div>
                @endif
                <form method="POST" action="{{ route('two-factor.verify') }}" class="auth-form email-code-form">
                    @csrf<label for="two-factor-code">Six-digit code</label><input id="two-factor-code" name="code"
                        type="text" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{6}"
                        maxlength="6" placeholder="000000" aria-describedby="two-factor-help" required autofocus><small
                        id="two-factor-help" class="field-hint">For your security, five incorrect attempts will restart
                        sign-in.</small><button class="primary-button" type="submit">Verify and sign in <span
                            aria-hidden="true">→</span></button></form>
                <form method="POST" action="{{ route('two-factor.resend') }}" class="email-security-actions">
                    @csrf<button type="submit" class="secondary-small-button">Send another code</button></form>
                <a class="auth-back" href="{{ route('login') }}">← Start sign-in again</a>
            </section>
            <p class="auth-note">If you did not try to sign in, ignore the code and consider changing your password.</p>
        </main>
        <script src="{{ asset('js/theme.js?v=20261119-draggable-settings') }}" defer></script>
    </body>

</html>
