<!DOCTYPE html>
<html lang="en">

    <head>
        <script>
            (function() {
                try {
                    var saved = localStorage.getItem("fixmyblock-theme");
                    var theme = saved || (window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light");
                    document.documentElement.dataset.theme = theme;
                } catch (e) {
                    document.documentElement.dataset.theme = "light";
                }
            })();
        </script>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>Create account · FixMyBlock</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link
            href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap"
            rel="stylesheet">
        <link rel="stylesheet" href="{{ asset('css/dashboard.css?v=20261119-report-before-after') }}">
    </head>

    <body class="auth-page"><a class="skip-link" href="#auth-main">Skip to create account</a>
        <main class="auth-shell" id="auth-main"><a class="brand auth-brand" href="{{ route('home') }}"><span
                    class="brand-mark" aria-hidden="true">⌖</span><span
                    class="brand-name">fixmy<span>block</span></span></a>
            <section class="auth-card" aria-labelledby="auth-title">
                <p class="eyebrow">YOUR VOICE MATTERS</p>
                <h1 id="auth-title">Create your account</h1>
                <p class="auth-intro">A little neighborly care goes a long way. We’ll email you a verification link
                    before you can use your account.</p>
                @if ($errors->any())
                    <div class="form-alert" role="alert"><strong>Please check these details:</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form method="POST" action="{{ route('register.submit') }}" id="registration-form">@csrf<label
                        for="name">Your
                        name</label><input id="name" name="name" type="text" value="{{ old('name') }}"
                        autocomplete="name" maxlength="80" required autofocus><label for="email">Email
                        address</label><input id="email" name="email" type="email" value="{{ old('email') }}"
                        autocomplete="email" required><label for="location">City or neighborhood <span
                            class="field-hint">Optional</span></label><input id="location" name="location"
                        type="text" value="{{ old('location') }}" maxlength="160" autocomplete="address-level2"
                        aria-describedby="location-help"><small id="location-help" class="field-hint">Optional
                        neighborhood shown to admins for account recovery.</small>
                    <input type="hidden" name="location_tracking_enabled" value="0">
                    <label class="location-consent-label"><input id="location-tracking-enabled" type="checkbox"
                            name="location_tracking_enabled" value="1" @checked(old('location_tracking_enabled', '1') === '1')>
                        Save my device location when I create my account and when I sign in</label>
                    <p class="field-hint" id="location-tracking-help">On by default. Your browser may ask permission.
                        Support reviews this location only if you report that your account may have been hacked.</p>
                    <input type="hidden" name="latitude" id="signup-latitude">
                    <input type="hidden" name="longitude" id="signup-longitude">
                    <p class="field-hint" id="location-capture-status" aria-live="polite"></p>
                    <label for="password">Password <span class="field-hint">At least 8
                            characters</span></label><input id="password" name="password" type="password"
                        autocomplete="new-password" minlength="8" required><label for="password_confirmation">Confirm
                        password</label><input id="password_confirmation" name="password_confirmation" type="password"
                        autocomplete="new-password" minlength="8" required><button class="primary-button"
                        type="submit">Create account</button>
                </form>
                <p class="auth-switch">Already have an account? <a href="{{ route('login') }}">Sign in</a></p><a
                    class="auth-back" href="{{ route('map') }}">← Back to map</a>
            </section>
            <p class="auth-note">Use your account to report local issues with a photo and location.</p>
        </main>
        @include('partials.login-location-capture')
        <script src="{{ asset('js/theme.js?v=20261119-draggable-settings') }}" defer></script>
        <script>
            (() => {
                const form = document.getElementById('registration-form');
                const enabled = document.getElementById('location-tracking-enabled');
                const status = document.getElementById('location-capture-status');
                let continueSubmit = false;
                form.addEventListener('submit', (event) => {
                    if (continueSubmit || !enabled.checked || !navigator.geolocation) return;
                    event.preventDefault();
                    status.textContent =
                        'Requesting location permission. You can continue if location is unavailable.';
                    navigator.geolocation.getCurrentPosition((position) => {
                        document.getElementById('signup-latitude').value = position.coords.latitude;
                        document.getElementById('signup-longitude').value = position.coords.longitude;
                        continueSubmit = true;
                        form.requestSubmit();
                    }, () => {
                        status.textContent =
                            'Location unavailable. Your account will still be created without it.';
                        continueSubmit = true;
                        form.requestSubmit();
                    }, {
                        enableHighAccuracy: false,
                        timeout: 8000,
                        maximumAge: 300000
                    });
                });
            })();
        </script>
    </body>

</html>
