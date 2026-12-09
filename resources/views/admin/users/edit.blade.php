<!DOCTYPE html>
<html lang="en">

    <head>
        <script>
            (function() {
                try {
                    var saved = localStorage.getItem("fixmyblock-theme");
                    document.documentElement.dataset.theme = saved || (window.matchMedia("(prefers-color-scheme: dark)")
                        .matches ? "dark" : "light");
                } catch (e) {
                    document.documentElement.dataset.theme = "light";
                }
            })();
        </script>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Edit account · FixMyBlock</title>
        <link rel="stylesheet" href="{{ asset('css/dashboard.css?v=20261119-admin-action-confirm') }}">
    </head>

    <body class="account-page settings-page">
        <a class="skip-link" href="#main-content">Skip to account editor</a>
        <main class="account-page-main settings-main" id="main-content">
            <a href="{{ route('admin.dashboard') }}#people-queue" class="back-link">← Admin dashboard</a>
            <section class="settings-welcome">
                <div>
                    <p class="eyebrow">ACCOUNT MANAGEMENT</p>
                    <h1>Edit account</h1>
                    <p>Update {{ $user->name }}’s name, email, and optional recovery location. Role and credit changes
                        are managed separately.</p>
                </div>
                <div class="settings-profile"><span class="member-avatar"
                        aria-hidden="true">{{ collect(explode(' ', $user->name))->map(fn($part) => mb_substr($part, 0, 1))->take(2)->join('') }}</span><span><strong>{{ $user->name }}</strong><small>Joined
                            {{ $user->created_at->format('M j, Y · H:i') }}</small></span></div>
            </section>
            @if (session('success'))
                <div class="success-banner" role="status"><span aria-hidden="true">✓</span>{{ session('success') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="form-alert" role="alert"><strong>We couldn’t save those changes.</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <section class="settings-card" aria-labelledby="edit-user-title">
                <div class="settings-card-heading"><span class="settings-card-icon" aria-hidden="true">♙</span>
                    <div>
                        <p class="eyebrow">PROFILE</p>
                        <h2 id="edit-user-title">Profile details</h2>
                        <p>Profile edits are recorded in the admin activity log.</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('admin.users.update', $user) }}" class="settings-form"
                    data-confirm-title="Apply account changes?"
                    data-confirm-message="Save the updated profile details for {{ $user->name }}? These changes will be recorded in the activity log."
                    data-confirm-label="Apply changes">
                    @csrf
                    @method('PATCH')
                    <label for="name">Full name</label><input id="name" name="name"
                        value="{{ old('name', $user->name) }}" maxlength="80" autocomplete="name" required>
                    <label for="email">Email address</label><input id="email" name="email" type="email"
                        value="{{ old('email', $user->email) }}" autocomplete="email" required>
                    <label for="location">City or neighborhood <span>Optional · helps account
                            recovery</span></label><input id="location" name="location" maxlength="160"
                        value="{{ old('location', $user->location) }}" autocomplete="address-level2"
                        aria-describedby="location-help">
                    <small id="location-help" class="field-hint">Visible to admins only. The account holder can change
                        or remove this from their settings.</small>
                    <button class="primary-button" type="submit">Save account</button>
                </form>
            </section>
            <footer class="page-footer"><span>FixMyBlock administration</span><span>Every profile edit is
                    timestamped.</span></footer>
        </main>
        @include('partials.admin-action-confirm')
        @include('partials.login-location-capture')
        <script src="{{ asset('js/admin-action-confirm.js?v=20261119-admin-action-confirm') }}" defer></script>
        <script src="{{ asset('js/theme.js?v=20261119-draggable-settings') }}" defer></script>
    </body>

</html>
