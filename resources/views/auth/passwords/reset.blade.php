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
        <title>Set a new password · FixMyBlock</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link
            href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap"
            rel="stylesheet">
        <link rel="stylesheet" href="{{ asset('css/dashboard.css?v=20261119-report-before-after') }}">
    </head>

    <body class="auth-page">
        <a class="skip-link" href="#reset-main">Skip to new password</a>
        <main class="auth-shell auth-shell-wide" id="reset-main">
            <a class="brand auth-brand" href="{{ route('home') }}"><span class="brand-mark"
                    aria-hidden="true">⌖</span><span class="brand-name">fixmy<span>block</span></span></a>
            <div class="auth-layout">
                <aside class="auth-visual auth-visual-recovery" aria-label="Secure password recovery">
                    <span class="auth-orbit auth-orbit-one" aria-hidden="true"></span><span
                        class="auth-orbit auth-orbit-two" aria-hidden="true"></span>
                    <span class="auth-visual-kicker">SECURE ACCOUNT RECOVERY</span>
                    <div class="auth-visual-mark" aria-hidden="true">⌑</div>
                    <h2>Choose a password<br>only you know.</h2>
                    <p>Your password stays private. Support staff can’t view or choose it.</p>
                    <div class="auth-visual-note"><span class="auth-visual-dot" aria-hidden="true"></span> Private by
                        design</div>
                </aside>
                <section class="auth-card" aria-labelledby="reset-title">
                    <p class="eyebrow">ONE LAST STEP</p>
                    <h1 id="reset-title">Set a new password</h1>
                    <p class="auth-intro">Choose a strong password with at least 8 characters.</p>
                    @if ($errors->any())
                        <div class="form-alert" role="alert">{{ $errors->first() }}</div>
                    @endif
                    <form method="POST" action="{{ route('password.update-reset') }}" class="auth-form">@csrf
                        <input type="hidden" name="token" value="{{ $token }}">
                        <label for="email">Account email</label><input id="email" name="email" type="email"
                            value="{{ old('email', $email) }}" autocomplete="email" placeholder="you@example.com"
                            required>
                        <label for="password">New password</label><input id="password" name="password" type="password"
                            autocomplete="new-password" minlength="8" required>
                        <label for="password_confirmation">Confirm new password</label><input id="password_confirmation"
                            name="password_confirmation" type="password" autocomplete="new-password" minlength="8"
                            required>
                        <button class="primary-button" type="submit">Save new password <span
                                aria-hidden="true">→</span></button>
                    </form>
                    <a class="auth-back auth-back-spaced" href="{{ route('login') }}">← Back to sign in</a>
                </section>
            </div>
        </main>
        <script src="{{ asset('js/theme.js?v=20261119-draggable-settings') }}" defer></script>
    </body>

</html>
