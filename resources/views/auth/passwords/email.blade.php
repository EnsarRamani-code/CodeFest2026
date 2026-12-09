<!DOCTYPE html>
<html lang="en">

    <head>
        <script>
            try {
                const saved = localStorage.getItem("fixmyblock-theme");
                document.documentElement.dataset.theme = saved || (window.matchMedia("(prefers-color-scheme: dark)").matches ?
                    "dark" : "light");
            } catch (_) {
                document.documentElement.dataset.theme = "light";
            }
        </script>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#f3f7f2">
        <title>Reset password · FixMyBlock</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link
            href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap"
            rel="stylesheet">
        <link rel="stylesheet" href="{{ asset('css/dashboard.css?v=20261119-report-before-after') }}">
    </head>

    <body class="auth-page">
        <a class="skip-link" href="#reset-main">Skip to password reset</a>
        <main class="auth-shell auth-shell-wide" id="reset-main">
            <a class="brand auth-brand" href="{{ route('home') }}"><span class="brand-mark"
                    aria-hidden="true">⌖</span><span class="brand-name">fixmy<span>block</span></span></a>
            <div class="auth-layout">
                <aside class="auth-visual auth-visual-recovery" aria-label="Account recovery information">
                    <span class="auth-orbit auth-orbit-one" aria-hidden="true"></span><span
                        class="auth-orbit auth-orbit-two" aria-hidden="true"></span>
                    <span class="auth-visual-kicker">ACCOUNT RECOVERY</span>
                    <div class="auth-visual-mark" aria-hidden="true">✉</div>
                    <h2>Let’s get you<br>back to your block.</h2>
                    <p>We’ll send a private, time-limited link to the email on your account. Support can’t see or choose
                        your password.</p>
                    <div class="auth-visual-note"><span class="auth-visual-dot" aria-hidden="true"></span> Secure link ·
                        Private password</div>
                </aside>
                <section class="auth-card" aria-labelledby="reset-title">
                    <p class="eyebrow">FORGOT YOUR PASSWORD?</p>
                    <h1 id="reset-title">Reset your password</h1>
                    <p class="auth-intro">Enter the email you use to sign in. We’ll send you a secure reset link.</p>
                    @if (session('status'))
                        <div class="success-banner" role="status">{{ session('status') }}</div>
                    @endif
                    @if (session('reset-error'))
                        <div class="form-alert" role="alert">{{ session('reset-error') }}</div>
                    @endif
                    @if ($errors->any())
                        <div class="form-alert" role="alert">{{ $errors->first() }}</div>
                    @endif
                    <form method="POST" action="{{ route('password.email') }}" class="auth-form">@csrf
                        <label for="email">Email address</label><input id="email" name="email" type="email"
                            value="{{ old('email') }}" autocomplete="email" placeholder="you@example.com" required
                            autofocus>
                        <button class="primary-button" type="submit">Send reset link <span
                                aria-hidden="true">→</span></button>
                    </form>
                    <a class="auth-back auth-back-spaced" href="{{ route('login') }}">← Back to sign in</a>
                </section>
            </div>
            <p class="auth-note">If the message doesn’t arrive, check your spam folder or contact support.</p>
        </main>
        <script src="{{ asset('js/theme.js?v=20261119-draggable-settings') }}" defer></script>
    </body>

</html>
