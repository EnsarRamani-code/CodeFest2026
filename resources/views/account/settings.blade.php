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
        <meta name="theme-color" content="#f6f7f5">
        <title>Account settings · FixMyBlock</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link
            href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap"
            rel="stylesheet">
        <link rel="stylesheet" href="{{ asset('css/dashboard.css?v=20261119-admin-change-review') }}">
    </head>

    <body class="account-page settings-page">
        <a class="skip-link" href="#main-content">Skip to account settings</a>
        <header class="account-page-header">
            <a class="brand" href="{{ route('home') }}"><span class="brand-mark" aria-hidden="true">⌖</span><span
                    class="brand-name">fixmy<span>block</span></span></a>
            <nav aria-label="Account navigation">
                <a href="{{ route('map') }}">Community</a>
                <a href="{{ route('my-reports') }}">My contributions</a>
                <a href="{{ route('shop.index') }}" class="account-header-credit">✦
                    {{ number_format($user->credit_balance) }} credits</a>
                @if ($user->hasAdminAccess())
                    <a href="{{ route('admin.dashboard') }}">Admin dashboard</a>
                @endif
                @if ($user->hasWorkAdminAccess())
                    <a href="{{ route('work-admin.index') }}">Work updates</a>
                @endif
            </nav>
        </header>
        <main class="account-page-main settings-main" id="main-content">
            <a href="{{ route('map') }}" class="back-link">← Community</a>
            <section class="settings-welcome">
                <div>
                    <p class="eyebrow">YOUR ACCOUNT, YOUR CONTROL</p>
                    <h1>Account settings</h1>
                    <p>Update your details, keep your sign-in secure, or remove your account.</p>
                </div>
                <div class="settings-profile"><span class="member-avatar"
                        aria-hidden="true">{{ collect(explode(' ', $user->name))->map(fn($part) => mb_substr($part, 0, 1))->take(2)->join('') }}</span><span><strong>{{ $user->name }}</strong><small>{{ $user->is_superadmin ? 'Superadmin' : ($user->is_admin ? 'Community admin' : 'Community member') }}</small></span>
                </div>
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
            <div class="settings-grid">
                <section class="settings-card" aria-labelledby="profile-title">
                    <div class="settings-card-heading"><span class="settings-card-icon" aria-hidden="true">♙</span>
                        <div>
                            <p class="eyebrow">PROFILE</p>
                            <h2 id="profile-title">Name and email</h2>
                            <p>Use the email address you use to sign in.</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('account.profile') }}" class="settings-form">@csrf
                        @method('PATCH')
                        <label for="name">Full name</label><input id="name" name="name"
                            value="{{ old('name', $user->name) }}" maxlength="80" autocomplete="name" required>
                        <label for="email">Email address</label><input id="email" name="email" type="email"
                            value="{{ old('email', $user->email) }}" autocomplete="email" required>
                        <label for="profile-location">City or neighborhood <span>Optional · helps account
                                recovery</span></label><input id="profile-location" name="location" type="text"
                            maxlength="160" value="{{ old('location', $user->location) }}"
                            autocomplete="address-level2" aria-describedby="profile-location-help">
                        <small id="profile-location-help" class="field-hint">Visible to admins only. You can update or
                            remove it anytime.</small>
                        <input type="hidden" name="location_tracking_enabled" value="0">
                        <label class="location-preference-label"><input type="checkbox" name="location_tracking_enabled"
                                value="1" @checked(old('location_tracking_enabled', $user->location_tracking_enabled ? '1' : '0') === '1')> Save my device location at account creation
                            and successful sign-ins</label>
                        <small class="field-hint">On by default. Your browser may ask permission. Support reviews this
                            location only if you report that your account may have been hacked. Turn this off any time
                            to stop recording future locations.</small>
                        <label for="profile-current-password">Current password <span>Confirm it’s
                                you</span></label><input id="profile-current-password" name="current_password"
                            type="password" autocomplete="current-password" required>
                        <button class="primary-button" type="submit">Save profile</button>
                    </form>
                </section>
                <section class="settings-card" aria-labelledby="password-title">
                    <div class="settings-card-heading"><span class="settings-card-icon settings-security-icon"
                            aria-hidden="true">◇</span>
                        <div>
                            <p class="eyebrow">SIGN-IN SECURITY</p>
                            <h2 id="password-title">Change password</h2>
                            <p>Choose a password with at least eight characters.</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('account.password') }}" class="settings-form">@csrf
                        @method('PATCH')
                        <label for="password-current">Current password</label><input id="password-current"
                            name="current_password" type="password" autocomplete="current-password" required>
                        <label for="password">New password</label><input id="password" name="password"
                            type="password" minlength="8" autocomplete="new-password" required>
                        <label for="password-confirmation">Confirm new password</label><input
                            id="password-confirmation" name="password_confirmation" type="password" minlength="8"
                            autocomplete="new-password" required>
                        <button class="secondary-small-button settings-save-button" type="submit">Update
                            password</button>
                    </form>
                </section>
                <section class="settings-card" aria-labelledby="two-factor-settings-title">
                    <div class="settings-card-heading"><span class="settings-card-icon settings-security-icon"
                            aria-hidden="true">⌑</span>
                        <div>
                            <p class="eyebrow">EXTRA SIGN-IN PROTECTION</p>
                            <h2 id="two-factor-settings-title">Email two-factor authentication</h2>
                            <p>A one-time code is sent to your verified email each time you sign in.</p>
                        </div>
                    </div>
                    <div class="two-factor-state {{ $emailTwoFactorEnabled ? 'is-enabled' : '' }}" role="status">
                        <span
                            aria-hidden="true">{{ $emailTwoFactorEnabled ? '✓' : '○' }}</span><strong>{{ $emailTwoFactorEnabled ? 'On' : 'Off' }}</strong><span>{{ $emailTwoFactorEnabled ? 'A password alone cannot sign in to your account.' : 'Add a second check after your password.' }}</span>
                    </div>
                    <form method="POST" action="{{ route('account.two-factor') }}"
                        class="settings-form two-factor-settings-form">@csrf @method('PATCH')<input type="hidden"
                            name="enabled" value="{{ $emailTwoFactorEnabled ? '0' : '1' }}"><label
                            for="two-factor-current-password">Current password <span>Confirm it’s
                                you</span></label><input id="two-factor-current-password" name="current_password"
                            type="password" autocomplete="current-password" required><button
                            class="{{ $emailTwoFactorEnabled ? 'secondary-small-button' : 'primary-button' }}"
                            type="submit">{{ $emailTwoFactorEnabled ? 'Turn off email 2FA' : 'Turn on email 2FA' }}</button>
                    </form>
                    <p class="field-hint">Keep access to this inbox. Codes expire after 10 minutes and are never stored
                        in readable form.</p>
                </section>
            </div>
            @if ($supportPasswordChangeRequests->isNotEmpty())
                <section class="panel account-support-requests" aria-labelledby="password-recommendations-title">
                    <div class="panel-heading">
                        <div>
                            <p class="eyebrow">SUPPORT</p>
                            <h2 id="password-recommendations-title">Password-change recommendation</h2>
                            <p class="section-subtitle">Support recommends changing your password. You choose it here;
                                support cannot see the password you enter.</p>
                        </div>
                    </div>
                    <div class="support-request-list">
                        @foreach ($supportPasswordChangeRequests as $passwordRequest)
                            <article class="support-request-card">
                                <div class="support-request-detail"><strong>Recommendation from
                                        {{ $passwordRequest->supportAgent?->name ?? 'Support staff' }}</strong>
                                    <p>{{ $passwordRequest->ticket?->subject ?? 'Support review' }}</p><small>Sent
                                        {{ $passwordRequest->created_at->format('M j, Y · H:i') }}</small>
                                </div>
                                <form method="POST"
                                    action="{{ route('account.password-change-requests.respond', $passwordRequest) }}"
                                    class="support-password-choice-form">@csrf<input type="hidden" name="response"
                                        value="accepted"><label
                                        for="password-choice-{{ $passwordRequest->id }}">Choose your new
                                        password</label><input id="password-choice-{{ $passwordRequest->id }}"
                                        type="password" name="password" autocomplete="new-password" minlength="8"
                                        required><label
                                        for="password-choice-confirm-{{ $passwordRequest->id }}">Confirm your new
                                        password</label><input id="password-choice-confirm-{{ $passwordRequest->id }}"
                                        type="password" name="password_confirmation" autocomplete="new-password"
                                        minlength="8" required><button type="submit" class="approve-button">Set my
                                        new password</button></form>
                                <form method="POST"
                                    action="{{ route('account.password-change-requests.respond', $passwordRequest) }}">
                                    @csrf<input type="hidden" name="response" value="declined"><button
                                        type="submit" class="decline-button">Dismiss recommendation</button></form>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endif
            @if ($supportChangeRequests->isNotEmpty())
                <section class="panel account-support-requests" aria-labelledby="account-support-requests-title">
                    <div class="panel-heading">
                        <div>
                            <p class="eyebrow">SUPPORT</p>
                            <h2 id="account-support-requests-title">Profile change requests</h2>
                            <p class="section-subtitle">Edit the suggested value to what you want, then accept it. An
                                admin reviews accepted changes before they take effect.</p>
                        </div>
                    </div>
                    <div class="support-request-list">
                        @foreach ($supportChangeRequests as $change)
                            <article class="support-request-card">
                                <div><strong>{{ ucfirst($change->field) }}</strong>
                                    <p><del>{{ $change->old_value ?: 'Empty' }}</del> <span
                                            aria-hidden="true">→</span> <ins>{{ $change->new_value }}</ins></p>
                                    <small>Suggested by {{ $change->supportAgent?->name ?? 'Support staff' }} ·
                                        {{ $change->created_at->format('M j, Y · H:i') }}</small>
                                    @if ($change->review_note)
                                        <p class="field-hint">{{ $change->review_note }}</p>
                                    @endif
                                </div>
                                @if ($change->status === 'pending')
                                    <div class="support-response-actions support-custom-response">
                                        <form method="POST"
                                            action="{{ route('account.support-requests.respond', $change) }}">
                                            @csrf<input type="hidden" name="response" value="accepted"><label
                                                for="custom-change-value-{{ $change->id }}">Your preferred
                                                {{ $change->field }} value</label><input
                                                id="custom-change-value-{{ $change->id }}"
                                                type="{{ $change->field === 'email' ? 'email' : 'text' }}"
                                                name="custom_value"
                                                value="{{ old('custom_value', $change->new_value) }}"
                                                maxlength="{{ $change->field === 'name' ? 80 : ($change->field === 'email' ? 255 : 160) }}"
                                                required><small>You can change the suggestion before accepting
                                                it.</small><button type="submit" class="approve-button">Accept my
                                                chosen change</button></form>
                                        <form method="POST"
                                            action="{{ route('account.support-requests.respond', $change) }}">
                                            @csrf<input type="hidden" name="response" value="denied"><button
                                                type="submit" class="decline-button">Decline request</button></form>
                                    </div>
                                @else
                                    <span
                                        class="role-pill role-{{ in_array($change->status, ['accepted', 'approved']) ? 'admin' : 'member' }}">{{ ucfirst($change->status) }}</span>
                                @endif
                            </article>
                        @endforeach
                    </div>
                </section>
            @endif
            <section class="panel account-support-requests" aria-labelledby="contact-support-title">
                <div class="panel-heading">
                    <div>
                        <p class="eyebrow">NEED A HAND?</p>
                        <h2 id="contact-support-title">Contact support</h2>
                        <p class="section-subtitle">Send a private message to the support team. You can check their
                            reply and request status here.</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('account.contact-support') }}"
                    class="settings-form contact-support-form">@csrf
                    <label for="support-subject">Subject</label><input id="support-subject" name="subject"
                        maxlength="140" value="{{ old('subject') }}" required>
                    <label for="support-category">What do you need help with?</label><select id="support-category"
                        name="category" required>
                        <option value="account">Account</option>
                        <option value="report">A report</option>
                        <option value="credits">Credits or rewards</option>
                        <option value="technical">Technical issue</option>
                        <option value="other">Something else</option>
                    </select>
                    <label for="support-message">Message</label>
                    <textarea id="support-message" name="message" rows="5" minlength="10" maxlength="5000" required>{{ old('message') }}</textarea>
                    <button type="submit" class="primary-button">Send to support</button>
                </form>
                <div class="support-request-list account-ticket-list">
                    @forelse ($supportTickets as $ticket)
                        <article class="support-request-card account-support-ticket">
                            <div class="support-request-detail"><strong>{{ $ticket->subject }}</strong>
                                <p>{{ \Illuminate\Support\Str::limit($ticket->messages->last()?->message ?? $ticket->message, 120) }}
                                </p><small>{{ ucfirst(str_replace('_', ' ', $ticket->category)) }} · Sent
                                    {{ $ticket->created_at->format('M j, Y · H:i') }}</small>
                            </div><span
                                class="role-pill role-{{ in_array($ticket->status, ['answered', 'closed']) ? 'admin' : 'member' }}">{{ ucfirst(str_replace('_', ' ', $ticket->status)) }}</span><button
                                type="button" class="secondary-small-button"
                                data-open-thread="ticket-thread-{{ $ticket->id }}">More</button>
                            <dialog class="support-thread-dialog" id="ticket-thread-{{ $ticket->id }}"
                                aria-labelledby="ticket-thread-title-{{ $ticket->id }}">
                                <div class="support-thread-window">
                                    <header>
                                        <div>
                                            <p class="eyebrow">PRIVATE SUPPORT THREAD</p>
                                            <h3 id="ticket-thread-title-{{ $ticket->id }}">{{ $ticket->subject }}
                                            </h3>
                                            <p>{{ ucfirst(str_replace('_', ' ', $ticket->status)) }} ·
                                                {{ $ticket->created_at->format('M j, Y') }}</p>
                                        </div><button type="button" class="secondary-small-button" data-close-thread
                                            aria-label="Close conversation">Close</button>
                                    </header>
                                    <div class="support-thread-messages">
                                        @foreach ($ticket->messages as $message)
                                            <article
                                                class="thread-bubble {{ $message->user_id === auth()->id() ? 'thread-bubble-agent' : 'thread-bubble-owner' }}">
                                                <div>
                                                    <strong>{{ $message->user_id === auth()->id() ? 'You' : $message->user?->name ?? 'Support team' }}</strong><time>{{ $message->created_at->format('M j, Y · H:i') }}</time>
                                                </div>
                                                <p>{{ $message->message }}</p>
                                            </article>
                                        @endforeach
                                    </div>
                                    @if ($ticket->status !== 'closed')
                                        <form method="POST"
                                            action="{{ route('account.support-tickets.reply', $ticket) }}"
                                            class="support-thread-reply-form">@csrf<label
                                                for="thread-reply-{{ $ticket->id }}">Reply to support</label>
                                            <textarea id="thread-reply-{{ $ticket->id }}" name="message" rows="3" maxlength="5000" required></textarea><button type="submit"
                                                class="primary-button">Send message</button>
                                    </form>@else<p class="field-hint">This support conversation has been closed.
                                        </p>
                                    @endif
                                </div>
                            </dialog>
                        </article>
                    @empty
                        <p class="queue-empty">You haven’t contacted support yet.</p>
                    @endforelse
                </div>
            </section>
            <section class="settings-danger-card" aria-labelledby="delete-account-title">
                <div>
                    <p class="eyebrow">ACCOUNT REMOVAL</p>
                    <h2 id="delete-account-title">Delete your account</h2>
                    <p>Your profile and sign-in will be removed. Published reports stay on the community map with your
                        name removed.</p>
                    @if ($user->is_superadmin)
                        <p class="protected-role">The protected superadmin account cannot be deleted from this page.
                        </p>
                    @endif
                </div>
                @unless ($user->is_superadmin)
                    <form method="POST" action="{{ route('account.destroy') }}" class="settings-delete-form"
                        onsubmit="return confirm('Delete your FixMyBlock account? This cannot be undone.')">@csrf
                        @method('DELETE')
                        <label for="delete-current-password">Current password</label><input id="delete-current-password"
                            name="current_password" type="password" autocomplete="current-password" required>
                        <label class="delete-confirm-label"><input type="checkbox" name="confirm_delete" value="1"
                                required> I understand that my account will be deleted.</label>
                        <button type="submit" class="danger-button">Delete my account</button>
                    </form>
                @endunless
            </section>
            <footer class="page-footer"><span>FixMyBlock account settings</span><span>Your email is used for sign-in
                    and is not shown on public reports.</span></footer>
        </main>
        @include('partials.login-location-capture')
        <script>
            document.querySelectorAll('[data-open-thread]').forEach(button => button.addEventListener('click', () => document
                .getElementById(button.dataset.openThread)?.showModal()));
            document.querySelectorAll('[data-close-thread]').forEach(button => button.addEventListener('click', () => button
                .closest('dialog')?.close()));
            document.querySelectorAll('.support-thread-dialog').forEach(dialog => dialog.addEventListener('click', event => {
                if (event.target === dialog) dialog.close();
            }));
        </script>
        <script src="{{ asset('js/theme.js?v=20261119-draggable-settings') }}" defer></script>
    </body>

</html>
