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
        <title>Sign in · FixMyBlock</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link
            href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap"
            rel="stylesheet">
        <link rel="stylesheet" href="{{ asset('css/dashboard.css?v=20261119-report-before-after') }}">
    </head>

    <body class="auth-page">
        <a class="skip-link" href="#auth-main">Skip to sign in</a>
        <main class="auth-shell auth-shell-wide" id="auth-main">
            <a class="brand auth-brand" href="{{ route('home') }}"><span class="brand-mark"
                    aria-hidden="true">⌖</span><span class="brand-name">fixmy<span>block</span></span></a>
            <div class="auth-layout">
                <aside class="auth-visual" aria-label="FixMyBlock community">
                    <span class="auth-orbit auth-orbit-one" aria-hidden="true"></span><span
                        class="auth-orbit auth-orbit-two" aria-hidden="true"></span>
                    <span class="auth-visual-kicker">BETTER BLOCKS, TOGETHER</span>
                    <div class="auth-visual-mark" aria-hidden="true">⌖</div>
                    <h2>Small reports.<br>Real neighborhood change.</h2>
                    <p>See what needs attention nearby, share a problem, and follow the fixes your community makes.</p>
                    <div class="auth-visual-note"><span class="auth-visual-dot" aria-hidden="true"></span> Your
                        community, in one place</div>
                </aside>
                <section class="auth-card" aria-labelledby="auth-title">
                    <p class="eyebrow">WELCOME BACK</p>
                    <h1 id="auth-title">Sign in to FixMyBlock</h1>
                    <p class="auth-intro">Pick up where your neighborhood left off. If extra sign-in protection is on,
                        we’ll email you a one-time code.</p>
                    @if (session('success'))
                        <div class="success-banner" role="status">{{ session('success') }}</div>
                    @endif
                    @if ($errors->any())
                        <div class="form-alert" role="alert">{{ $errors->first() }}</div>
                    @endif
                    <form method="POST" action="{{ route('login.submit') }}" class="auth-form">@csrf
                        <label for="email">Email address</label><input id="email" name="email" type="email"
                            value="{{ old('email') }}" autocomplete="email" placeholder="you@example.com" required
                            autofocus>
                        <div class="auth-field-heading"><label for="password">Password</label><a
                                href="{{ route('password.request') }}">Forgot password?</a></div>
                        <input id="password" name="password" type="password" autocomplete="current-password"
                            placeholder="Enter your password" required>
                        <label class="check-label"><input type="checkbox" name="remember" value="1"> Keep me signed
                            in</label>
                        <button class="primary-button" type="submit">Sign in <span aria-hidden="true">→</span></button>
                    </form>
                    <p class="auth-switch">New to FixMyBlock? <a href="{{ route('register') }}">Create an account</a>
                    </p>
                    <a class="auth-back" href="{{ route('map') }}">← Back to map</a>
                </section>
            </div>
            <p class="auth-note">Your account helps keep community reports helpful and accountable.</p>
        </main>
        @include('partials.login-location-capture')
        <script src="{{ asset('js/theme.js?v=20261119-draggable-settings') }}" defer></script>
    </body>

</html>
