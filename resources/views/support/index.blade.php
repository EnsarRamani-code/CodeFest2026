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
        <title>Support desk · FixMyBlock</title>
        <link rel="stylesheet" href="{{ asset('css/dashboard.css?v=20261119-admin-change-review') }}">
    </head>

    <body>
        <a class="skip-link" href="#support-main">Skip to support desk</a>
        <div class="app-shell">
            <aside class="sidebar" aria-label="Support navigation">
                <a class="brand" href="{{ route('home') }}"><span class="brand-mark" aria-hidden="true">⌖</span><span
                        class="brand-name">fixmy<span>block</span></span></a>
                <nav class="nav-list" aria-label="Support navigation links">
                    <div class="nav-group nav-group-map">
                        <h2 class="nav-group-title">Map</h2><a class="nav-item" href="{{ route('map') }}"><span
                                class="nav-icon" aria-hidden="true">⌖</span>Map</a>
                    </div>
                    <div class="nav-group">
                        <h2 class="nav-group-title">SUPPORT</h2><a class="nav-item active"
                            href="{{ route('support.index') }}" aria-current="page"><span class="nav-icon"
                                aria-hidden="true">♧</span>Support desk</a>
                        @if (auth()->user()->is_superadmin)
                            <a class="nav-item" href="{{ route('admin.support-requests') }}"><span class="nav-icon"
                                    aria-hidden="true">✓</span>Change request review</a>
                        @endif
                    </div>
                    @if (auth()->user()->hasAdminAccess())
                        <div class="nav-group">
                            <h2 class="nav-group-title">COMMUNITY</h2><a class="nav-item"
                                href="{{ route('dashboard') }}"><span class="nav-icon" aria-hidden="true">⌂</span>Community
                                overview</a>
                        </div>
                        <div class="nav-group">
                            <h2 class="nav-group-title">ADMINISTRATION</h2><a class="nav-item"
                                href="{{ route('admin.dashboard') }}"><span class="nav-icon"
                                    aria-hidden="true">⌂</span>Admin dashboard</a>
                        </div>
                    @endif
                    <div class="nav-group nav-group-account">
                        <h2 class="nav-group-title">ACCOUNT</h2><a class="nav-item"
                            href="{{ route('account.settings') }}"><span class="nav-icon" aria-hidden="true">⚙</span>My
                            account</a>
                    </div>
                </nav>
                <div class="sidebar-bottom">
                    <div class="user-card"><span class="avatar"
                            aria-hidden="true">{{ collect(explode(' ', auth()->user()->name))->map(fn($part) => mb_substr($part, 0, 1))->take(2)->join('') }}</span><span
                            class="user-details"><strong>{{ auth()->user()->name }}</strong><small>{{ auth()->user()->is_superadmin ? 'Superadmin' : 'Support agent' }}</small></span>
                        <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit"
                                class="more-button" aria-label="Sign out">↪</button></form>
                    </div>
                </div>
            </aside>
            <div class="main-column">
                <header class="topbar">
                    <div class="breadcrumb"><span>Support</span><span aria-hidden="true">/</span><strong>Support
                            desk</strong></div>
                    <div class="topbar-actions"><a class="dashboard-return" href="{{ route('map') }}">← Map</a></div>
                </header>
                <main id="support-main" class="content admin-content support-content">
                    <section class="page-intro">
                        <div>
                            <p class="eyebrow">ACCOUNT CARE</p>
                            <h1>Support desk</h1>
                            <p class="intro-copy">Review the account’s activity history and suggest a profile correction
                                for the account holder to approve.</p>
                        </div>
                    </section>
                    @if (session('success'))
                        <div class="success-banner" role="status"><span
                                aria-hidden="true">✓</span>{{ session('success') }}</div>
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
                    @if ($securityAlerts->isNotEmpty())
                        <section class="security-review-alert security-queue-alert"
                            aria-labelledby="security-queue-title">
                            <div class="security-alert-icon" aria-hidden="true">!</div>
                            <div>
                                <p class="eyebrow">RECENT ACCOUNT SECURITY SIGNALS</p>
                                <h2 id="security-queue-title">Unfamiliar device and network password activity</h2>
                                <p>These password reset requests or changes came from a device type and IP not present
                                    in the account’s recent successful sign-ins. Signals need human review; IP addresses
                                    and browser details can be spoofed or change legitimately.</p>
                                @foreach ($securityAlerts as $alert)
                                    <div class="security-alert-record">
                                        <strong>{{ $alert->actor?->name ?? 'Unknown account' }} ·
                                            {{ $alert->changes['device'] ?? 'Unrecognized device' }}</strong><time>{{ $alert->created_at?->format('M j, Y · H:i:s') }}</time><span>{{ str_replace(['account.', '_'], ['', ' '], $alert->event) }}
                                            · IP: <code>{{ $alert->ip_address ?? 'Unavailable' }}</code></span>
                                        @if ($alert->actor)
                                            <a class="security-review-link"
                                                href="{{ route('support.index', ['user' => $alert->actor_user_id]) }}">Review
                                                account history</a>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </section>
                    @endif
                    <section class="panel support-user-search" aria-labelledby="support-user-search-title">
                        <div class="panel-heading">
                            <div>
                                <p class="eyebrow">FIND AN ACCOUNT</p>
                                <h2 id="support-user-search-title">Choose who needs help</h2>
                                <p class="section-subtitle">Search by name, email, or neighborhood.</p>
                            </div>
                        </div>
                        <form method="GET" action="{{ route('support.index') }}" class="support-user-search-form">
                            <label class="sr-only" for="support-user-query">Search accounts</label><input
                                id="support-user-query" type="search" name="user_q" value="{{ $userTerm }}"
                                maxlength="120" placeholder="Name, email, or neighborhood"><button type="submit"
                                class="primary-button">Find accounts</button></form>
                        @if ($userTerm !== '')
                            <div class="support-user-results" aria-live="polite">
                                @forelse ($users as $candidate)
                                    <a href="{{ route('support.index', ['user_q' => $userTerm, 'user' => $candidate->id]) }}"
                                        @if ($target?->id === $candidate->id) aria-current="true" class="selected" @endif><strong>{{ $candidate->name }}</strong><span>{{ $candidate->email }}
                                            · {{ $candidate->location ?: 'No location provided' }}</span></a>
                                @empty<p class="queue-empty">No matching community accounts.</p>
                                @endforelse
                            </div>
                        @endif
                    </section>

                    @if ($target)
                        <section class="support-person-card" aria-labelledby="support-person-title">
                            <div>
                                <p class="eyebrow">ACCOUNT ACTIVITY FILE</p>
                                <h2 id="support-person-title">{{ $target->name }}</h2>
                                <p>{{ $target->email }} · {{ $target->location ?: 'No location provided' }}</p>
                            </div><span class="role-pill role-member">{{ $target->credit_balance }} credits</span>
                        </section>
                        <div class="support-workspace">
                            <section class="panel support-log-panel" aria-labelledby="support-log-title">
                                <div class="panel-heading">
                                    <div>
                                        <p class="eyebrow">TIMESTAMPED ACCOUNT HISTORY</p>
                                        <h2 id="support-log-title">Activity log <span
                                                class="heading-count">{{ $logs->total() }}</span></h2>
                                        <p class="section-subtitle">Includes sign-ins and changes made to this account
                                            or its reports, rewards, and credits.</p>
                                    </div>
                                </div>
                                <div class="support-log-list">
                                    @forelse ($logs as $entry)
                                        <article class="support-log-entry">
                                            <div class="support-log-meta">
                                                <strong>{{ str_replace('.', ' · ', ucfirst($entry->event)) }}</strong><time
                                                    datetime="{{ $entry->created_at?->toIso8601String() }}">{{ $entry->created_at?->format('M j, Y · H:i:s') }}</time>
                                            </div>
                                            <p>{{ $entry->subject_type ? ucfirst(str_replace('_', ' ', $entry->subject_type)) . ' #' . $entry->subject_id : 'Sign-in event' }}
                                                · {{ $entry->actor?->name ?? 'System or deleted account' }}</p>
                                            @if ($entry->geo_location)
                                                <p class="support-location-note">Device location (support-only):
                                                    <code>{{ $entry->geo_location }}</code></p>
                                                @endif @if ($entry->changes)
                                                    <pre>{{ json_encode($entry->changes, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                                @endif
                                        </article>
                                    @empty<div class="queue-empty">No activity has been recorded for this account
                                            yet.</div>
                                    @endforelse
                                </div>
                                @if ($logs->hasPages())
                                    <nav class="database-pagination" aria-label="Account activity pages">
                                        @if ($logs->onFirstPage())
                                        <span aria-disabled="true">← Previous</span>@else<a
                                                href="{{ $logs->previousPageUrl() }}">← Previous</a>
                                        @endif
                                        <span>
                                            Page {{ $logs->currentPage() }} of {{ $logs->lastPage() }}</span>
                                        @if ($logs->hasMorePages())
                                        <a href="{{ $logs->nextPageUrl() }}">Next →</a>@else<span
                                                aria-disabled="true">Next →</span>
                                        @endif
                                    </nav>
                                @endif
                            </section>
                            <section class="panel support-proposal-panel" aria-labelledby="support-proposal-title">
                                <div class="panel-heading">
                                    <div>
                                        <p class="eyebrow">OWNER APPROVAL REQUIRED</p>
                                        <h2 id="support-proposal-title">Propose a profile correction</h2>
                                        <p class="section-subtitle">Only name, sign-in email, or neighborhood can be
                                            proposed here. The account holder must accept before an admin can apply it.
                                        </p>
                                    </div>
                                </div>
                                <form method="POST" action="{{ route('support.change-requests.store', $target) }}"
                                    class="settings-form support-proposal-form">@csrf<label for="support-field">Field
                                        to change</label><select id="support-field" name="field" required>
                                        <option value="name">Name</option>
                                        <option value="email">Email address</option>
                                        <option value="location">City or neighborhood</option>
                                    </select><label for="support-new-value">Proposed value</label>
                                    <textarea id="support-new-value" name="new_value" rows="4" maxlength="255" required></textarea><button type="submit" class="primary-button">Send
                                        change request</button>
                                </form>
                            </section>
                        </div>
                    @endif

                    <section class="panel support-requests-panel" aria-labelledby="support-tickets-title">
                        <div class="panel-heading">
                            <div>
                                <p class="eyebrow">CONTACT SUPPORT</p>
                                <h2 id="support-tickets-title">Community support requests</h2>
                                <p class="section-subtitle">Filter open and older requests. Requests stay available
                                    after 24 hours when you select All time.</p>
                            </div>
                        </div>
                        <form method="GET" action="{{ route('support.index') }}"
                            class="support-ticket-filter-form">
                            @if ($target)
                                <input type="hidden" name="user" value="{{ $target->id }}">
                                @endif @if ($userTerm !== '')
                                    <input type="hidden" name="user_q" value="{{ $userTerm }}">
                                @endif
                                <label for="support-ticket-status">Status</label><select id="support-ticket-status"
                                    name="ticket_status">
                                    <option value="open" @selected($ticketStatus === 'open')>Open</option>
                                    <option value="in_progress" @selected($ticketStatus === 'in_progress')>In progress</option>
                                    <option value="answered" @selected($ticketStatus === 'answered')>Answered</option>
                                    <option value="closed" @selected($ticketStatus === 'closed')>Closed</option>
                                    <option value="all" @selected($ticketStatus === 'all')>All statuses</option>
                                </select>
                                <label for="support-ticket-window">Time period</label><select
                                    id="support-ticket-window" name="ticket_window">
                                    <option value="24h" @selected($ticketWindow === '24h')>Last 24 hours</option>
                                    <option value="all" @selected($ticketWindow === 'all')>All time</option>
                                </select>
                                <button class="secondary-small-button" type="submit">Filter requests</button>
                        </form>
                        <div class="support-request-list">
                            @forelse ($tickets as $ticket)
                                <article class="support-request-card">
                                    <div class="support-request-detail"><strong>{{ $ticket->subject }} ·
                                            {{ $ticket->user?->name ?? 'Deleted account' }}</strong>
                                        <p>{{ \Illuminate\Support\Str::limit($ticket->messages->first()?->message ?? $ticket->message, 220) }}
                                        </p><small>{{ ucfirst(str_replace('_', ' ', $ticket->category)) }} ·
                                            {{ $ticket->user?->email }} · Submitted
                                            {{ $ticket->created_at->format('M j, Y · H:i') }}</small>
                                        @if ($ticket->has_security_alert)
                                            <small class="security-signal-pill" role="status">⚠ Security signal:
                                                unfamiliar device and network</small>
                                            @endif @if ($ticket->status === 'in_progress' && (int) $ticket->claimed_by !== (int) auth()->id())
                                                <small>🔒 In review by
                                                    {{ $ticket->reviewer?->name ?? 'another support agent' }}</small>
                                            @endif
                                    </div>
                                    @if ($ticket->status === 'in_progress' && (int) $ticket->claimed_by !== (int) auth()->id())
                                    <span class="review-lock-pill">Currently being reviewed</span>@else<a
                                            class="primary-button support-review-button"
                                            href="{{ route('support.tickets.review', $ticket) }}">Review request</a>
                                    @endif
                                </article>
                            @empty<p class="queue-empty">No requests match this filter.</p>
                            @endforelse
                        </div>
                        @if ($tickets->hasPages())
                            <nav class="database-pagination" aria-label="Support ticket pages">
                                @if ($tickets->onFirstPage())
                                <span aria-disabled="true">← Previous</span>@else<a
                                        href="{{ $tickets->previousPageUrl() }}">← Previous</a>
                                @endif
                                <span>
                                    Page {{ $tickets->currentPage() }} of {{ $tickets->lastPage() }}</span>
                                @if ($tickets->hasMorePages())
                                <a href="{{ $tickets->nextPageUrl() }}">Next →</a>@else<span
                                        aria-disabled="true">Next →</span>
                                @endif
                            </nav>
                        @endif
                    </section>
                    <section class="panel support-requests-panel" aria-labelledby="support-requests-title">
                        <div class="panel-heading">
                            <div>
                                <p class="eyebrow">REQUEST TRACKER</p>
                                <h2 id="support-requests-title">Profile change requests</h2>
                                <p class="section-subtitle">Your proposals and their current owner and admin decisions.
                                </p>
                            </div>
                        </div>
                        <div class="support-request-list">
                            @forelse ($changeRequests as $change)
                                <article class="support-request-card">
                                    <div><strong>{{ $change->targetUser?->name ?? 'Deleted account' }} ·
                                            {{ ucfirst($change->field) }}</strong>
                                        <p><del>{{ $change->old_value ?: 'Empty' }}</del> <span
                                                aria-hidden="true">→</span> <ins>{{ $change->new_value }}</ins></p>
                                        <small>Proposed by {{ $change->supportAgent?->name ?? 'Former support agent' }}
                                            · {{ $change->created_at->format('M j, Y · H:i') }}</small>
                                        @if ($change->review_note)
                                            <p class="field-hint">{{ $change->review_note }}</p>
                                        @endif
                                    </div><span
                                        class="role-pill role-{{ in_array($change->status, ['approved', 'accepted']) ? 'admin' : 'member' }}">{{ ucfirst($change->status) }}</span>
                                </article>
                            @empty<p class="queue-empty">No change requests to show.</p>
                            @endforelse
                        </div>
                    </section>
                </main>
            </div>
        </div>
        @include('partials.login-location-capture')
        <script src="{{ asset('js/theme.js?v=20261119-draggable-settings') }}" defer></script>
    </body>

</html>
