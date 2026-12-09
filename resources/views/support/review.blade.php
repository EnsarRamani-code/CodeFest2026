<!DOCTYPE html>
<html lang="en" data-theme="light">

    <head>
        <script>
            (function() {
                try {
                    var savedTheme = localStorage.getItem("fixmyblock-theme");
                    document.documentElement.dataset.theme = savedTheme ||
                        (window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light");
                } catch (_) {
                    document.documentElement.dataset.theme = "light";
                }
            })();
        </script>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Review support request · FixMyBlock</title>
        <link rel="stylesheet" href="{{ asset('css/dashboard.css?v=20261119-review-scrolls') }}">
    </head>

    <body class="support-review-page">
        <a class="skip-link" href="#review-main">Skip to review</a>
        <main id="review-main" class="support-review-layout">
            <header class="support-review-topbar"><a href="{{ route('support.index') }}" class="support-review-back">←
                    Back to support desk</a><span class="review-lock-pill">🔒 Assigned to
                    {{ auth()->user()->name }}</span></header>
            @if (session('success'))
                <div class="success-banner" role="status">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="form-alert" role="alert">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <section class="review-heading">
                <div>
                    <p class="eyebrow">SUPPORT CASE · #{{ $ticket->id }}</p>
                    <h1>{{ $ticket->subject }}</h1>
                    <p>{{ ucfirst(str_replace('_', ' ', $ticket->category)) }} · Submitted
                        {{ $ticket->created_at->format('M j, Y · H:i') }}</p>
                </div><span class="role-pill role-member">{{ ucfirst(str_replace('_', ' ', $ticket->status)) }}</span>
            </section>
            @if ($securityAlerts->isNotEmpty())
                <section class="security-review-alert" role="alert" aria-labelledby="security-alert-title">
                    <div class="security-alert-icon" aria-hidden="true">!</div>
                    <div>
                        <p class="eyebrow">SECURITY REVIEW</p>
                        <h2 id="security-alert-title">Password request or change from an unfamiliar device and network
                        </h2>
                        <p>A password reset request, password change, or completed reset came from a device type and IP
                            address not present in the account’s recent successful sign-ins. Review this signal with the
                            account history; browser details and IP addresses can be spoofed or change legitimately.</p>
                        @foreach ($securityAlerts as $alert)
                            <div class="security-alert-record">
                                <strong>{{ $alert->changes['device'] ?? 'Unrecognized device' }} ·
                                    {{ str_replace(['account.', '_'], ['', ' '], $alert->event) }}</strong><time>{{ $alert->created_at?->format('M j, Y · H:i:s') }}</time><span>IP
                                    address: <code>{{ $alert->ip_address ?? 'Unavailable' }}</code></span>
                                <details>
                                    <summary>Browser user agent</summary>
                                    <code>{{ $alert->user_agent ?? 'Unavailable' }}</code>
                                </details>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif
            <div class="review-case-layout">
                <div class="review-case-main">
                    <section class="review-person-card" aria-labelledby="review-person-title">
                        <div class="review-person-avatar" aria-hidden="true">
                            {{ collect(explode(' ', $ticket->user?->name ?? '?'))->map(fn($part) => mb_substr($part, 0, 1))->take(2)->join('') }}
                        </div>
                        <div class="review-person-info">
                            <p class="eyebrow">ACCOUNT HOLDER</p>
                            <h2 id="review-person-title">{{ $ticket->user?->name ?? 'Deleted account' }}</h2>
                            <div class="review-person-facts">
                                <span><small>Email</small>{{ $ticket->user?->email ?? 'Unavailable' }}</span><span><small>Neighborhood</small>{{ $ticket->user?->location ?: 'Not provided' }}</span><span><small>Credits</small>{{ $ticket->user?->credit_balance ?? 0 }}</span>
                            </div>
                        </div>
                    </section>
                    <section class="review-message-card">
                        <p class="eyebrow">MESSAGE FROM THE ACCOUNT HOLDER</p>
                        <p class="review-original-message">
                            {{ $ticket->messages->first()?->message ?? $ticket->message }}</p>
                    </section>
                    <section class="review-pinned-section" aria-labelledby="pinned-title">
                        <div class="review-section-title">
                            <div>
                                <p class="eyebrow">CASE NOTES</p>
                                <h2 id="pinned-title">Pinned information</h2>
                            </div><span>{{ $pinnedLogs->count() }} pinned</span>
                        </div>
                        <div class="review-history-list" tabindex="0" aria-label="Pinned account information">
                            @forelse ($pinnedLogs as $entry)
                                <article class="review-history-card is-pinned">
                                    <div>
                                        <strong>{{ str_replace('.', ' · ', ucfirst($entry->event)) }}</strong><time>{{ $entry->created_at?->format('M j, Y · H:i:s') }}</time>
                                        <p>{{ $entry->subject_type ? ucfirst(str_replace('_', ' ', $entry->subject_type)) . ' #' . $entry->subject_id : 'Account event' }}
                                            · {{ $entry->actor?->name ?? 'System' }}</p>
                                        @if ($entry->geo_location)
                                            <p class="support-location-note">Location (support-only):
                                                {{ $entry->geo_location }}</p>
                                        @endif
                                    </div>
                                    <form method="POST"
                                        action="{{ route('support.tickets.pin', [$ticket, $entry]) }}">@csrf<button
                                            type="submit" class="review-pin-button" aria-label="Unpin activity">★
                                            Pinned</button></form>
                                </article>
                            @empty<p class="queue-empty">Pin useful activity below to keep it close while reviewing.
                                </p>
                            @endforelse
                        </div>
                    </section>
                    <section class="review-history-section" aria-labelledby="history-title">
                        <div class="review-section-title">
                            <div>
                                <p class="eyebrow">ACCOUNT TIMELINE</p>
                                <h2 id="history-title">History</h2>
                                <p class="section-subtitle">Choose a history type to focus this timeline. Device
                                    locations are visible to support staff only.</p>
                            </div>
                            <form method="GET" action="{{ route('support.tickets.review', $ticket) }}"><label
                                    for="history-type">Show</label><select id="history-type" name="history"
                                    onchange="this.form.submit()">
                                    <option value="all" @selected($historyFilter === 'all')>All activity</option>
                                    <option value="login" @selected($historyFilter === 'login')>Logins</option>
                                    <option value="location" @selected($historyFilter === 'location')>Login locations</option>
                                    <option value="account" @selected($historyFilter === 'account')>Account changes</option>
                                    <option value="report" @selected($historyFilter === 'report')>Reports</option>
                                    <option value="credits" @selected($historyFilter === 'credits')>Credits and shop</option>
                                    <option value="other" @selected($historyFilter === 'other')>Other activity</option>
                                </select></form>
                        </div>
                        <div class="review-history-list" tabindex="0" aria-label="Scrollable account timeline">
                            @forelse ($logs as $entry)
                                <article class="review-history-card">
                                    <div>
                                        <strong>{{ str_replace('.', ' · ', ucfirst($entry->event)) }}</strong><time>{{ $entry->created_at?->format('M j, Y · H:i:s') }}</time>
                                        <p>{{ $entry->subject_type ? ucfirst(str_replace('_', ' ', $entry->subject_type)) . ' #' . $entry->subject_id : 'Account event' }}
                                            · {{ $entry->actor?->name ?? 'System or deleted account' }}</p>
                                        @if ($entry->geo_location)
                                            <p class="support-location-note">Location (support-only):
                                                {{ $entry->geo_location }}</p>
                                            @endif @if ($entry->ip_address)
                                                <p class="support-context-note">Request IP:
                                                    <code>{{ $entry->ip_address }}</code></p>
                                                @endif @if ($entry->user_agent)
                                                    <details class="support-device-details">
                                                        <summary>Device and browser details</summary>
                                                        <p>{{ $entry->user_agent }}</p>
                                                    </details>
                                                    @endif @if ($entry->changes)
                                                        <details>
                                                            <summary>View recorded changes</summary>
                                                            <pre>{{ json_encode($entry->changes, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                                        </details>
                                                    @endif
                                    </div>
                                    <form method="POST"
                                        action="{{ route('support.tickets.pin', [$ticket, $entry]) }}">@csrf<button
                                            type="submit" class="review-pin-button" aria-label="Pin activity">☆
                                            Pin</button></form>
                                </article>
                            @empty<p class="queue-empty">No activity matches this type.</p>
                            @endforelse
                        </div>
                    </section>
                    <section class="review-conversation-section" aria-labelledby="conversation-title">
                        <div class="review-section-title">
                            <div>
                                <p class="eyebrow">PRIVATE THREAD</p>
                                <h2 id="conversation-title">Conversation</h2>
                            </div>
                        </div>
                        <div class="review-message-thread" aria-live="polite">
                            @foreach ($ticket->messages as $message)
                                <article
                                    class="thread-bubble {{ $message->user_id === auth()->id() ? 'thread-bubble-agent' : 'thread-bubble-owner' }}">
                                    <div>
                                        <strong>{{ $message->user_id === auth()->id() ? 'You · Support' : $message->user?->name ?? 'Account holder' }}</strong><time>{{ $message->created_at->format('M j, Y · H:i') }}</time>
                                    </div>
                                    <p>{{ $message->message }}</p>
                                </article>
                            @endforeach
                        </div>
                        @if ($ticket->status !== 'closed')
                            <form method="POST" action="{{ route('support.tickets.reply', $ticket) }}"
                                class="review-reply-form">@csrf<label for="review-reply">Write a clear reply</label>
                                <textarea id="review-reply" name="message" rows="4" maxlength="5000" required></textarea>
                                <div><label for="review-next-status">After replying</label><select
                                        id="review-next-status" name="status">
                                        <option value="in_progress">Keep in progress</option>
                                        <option value="answered">Mark answered</option>
                                        <option value="closed">Close case</option>
                                    </select><button class="primary-button" type="submit">Send message</button></div>
                        </form>@else<p class="queue-empty">This conversation is closed.</p>
                        @endif
                    </section>
                    @if ($ticket->user && $ticket->status === 'in_progress' && (int) $ticket->claimed_by === (int) auth()->id())
                        <section class="review-account-actions" aria-labelledby="account-actions-title">
                            <div class="review-section-title">
                                <div>
                                    <p class="eyebrow">REVIEW OUTCOME</p>
                                    <h2 id="account-actions-title">Next step for the account holder</h2>
                                    <p class="section-subtitle">Send a secure password setup link, or propose a profile
                                        change for the account holder to accept or decline.</p>
                                </div>
                            </div>
                            <div class="review-action-grid">
                                <form method="POST"
                                    action="{{ route('support.tickets.password-change-recommendation', $ticket) }}"
                                    class="review-action-card">@csrf<p class="eyebrow">PASSWORD CHANGE</p>
                                    <h3>Recommend a password change</h3>
                                    <p>This adds a private request to the account holder’s Account settings. They choose
                                        and set their own password; support never sees it.</p><button
                                        class="primary-button" type="submit">Send password recommendation</button>
                                </form>
                                <form method="POST"
                                    action="{{ route('support.tickets.change-requests.store', $ticket) }}"
                                    class="review-action-card">@csrf<p class="eyebrow">PROFILE CORRECTION</p>
                                    <h3>Propose an account change</h3><label for="review-change-field">Account
                                        field</label><select id="review-change-field" name="field" required>
                                        <option value="name">Name</option>
                                        <option value="email">Email address</option>
                                        <option value="location">Neighborhood</option>
                                    </select><label for="review-change-value">Suggested value</label><input
                                        id="review-change-value" name="new_value" maxlength="255" required>
                                    <p class="field-hint">The account holder must accept. An admin gives final
                                        approval.</p><button class="secondary-small-button" type="submit">Send change
                                        for acceptance</button>
                                </form>
                            </div>
                        </section>
                    @endif
                </div>
                <aside class="review-location-sidebar" aria-label="Account and report locations">
                    <section class="review-access-locations" aria-labelledby="access-locations-title">
                        <div class="review-location-sidebar-heading">
                            <p class="eyebrow">DEVICE LOCATION HISTORY</p>
                            <h2 id="access-locations-title">Account &amp; sign-in locations</h2>
                            <p>Browser coordinates recorded at account creation and sign-in. Visible to support only.
                            </p><span class="review-location-count">{{ $accessLocations->count() }} recorded</span>
                        </div>
                        <div class="review-location-list" tabindex="0"
                            aria-label="Scrollable sign-in location history">
                            @forelse($accessLocations as $entry)
                                <article class="review-location-card">
                                    <div>
                                        <strong>{{ $entry->event === 'account.created' ? 'Account created' : 'Successful sign-in' }}</strong><time>{{ $entry->created_at?->format('M j, Y · H:i:s') }}</time><code>{{ $entry->geo_location }}</code>
                                    </div><a
                                        href="https://www.google.com/maps?q={{ rawurlencode($entry->geo_location) }}"
                                        target="_blank" rel="noopener noreferrer">Open in Google Maps ↗</a>
                                    <form method="POST"
                                        action="{{ route('support.tickets.pin', [$ticket, $entry]) }}">@csrf<button
                                            type="submit" class="review-pin-button">☆ Pin location</button></form>
                                </article>
                            @empty<p class="queue-empty">No coordinates have been saved yet. They’ll appear after a
                                    future visit when the account holder grants browser location permission.</p>
                            @endforelse
                        </div>
                    </section>
                    <section class="review-access-locations review-report-locations"
                        aria-labelledby="report-locations-title">
                        <div class="review-location-sidebar-heading">
                            <p class="eyebrow">REPORT LOCATION LOG</p>
                            <h2 id="report-locations-title">Submitted report locations</h2>
                            <p>Compare the reported issue coordinates with the account’s sign-in locations.</p><span
                                class="review-location-count">{{ $reportLocations->count() }} reports</span>
                        </div>
                        <div class="review-location-list">
                            @forelse($reportLocations as $reportLocation)
                                <article class="review-location-card">
                                    <div><strong>{{ $reportLocation->title }}</strong><time>Submitted
                                            {{ $reportLocation->created_at?->format('M j, Y · H:i:s') }} ·
                                            {{ $reportLocation->status }}</time><span>{{ $reportLocation->address }}</span><code>{{ $reportLocation->latitude }},
                                            {{ $reportLocation->longitude }}</code></div><a
                                        href="https://www.google.com/maps?q={{ $reportLocation->latitude }},{{ $reportLocation->longitude }}"
                                        target="_blank" rel="noopener noreferrer">Open report location in Google Maps
                                        ↗</a>
                                </article>
                            @empty<p class="queue-empty">No reports with coordinates have been recorded for this
                                    account.</p>
                            @endforelse
                        </div>
                    </section>
                </aside>
            </div>
        </main>
        <script src="{{ asset('js/theme.js?v=20261119-draggable-settings') }}" defer></script>
    </body>

</html>
