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
        <title>Support change review · FixMyBlock</title>
        <link rel="stylesheet" href="{{ asset('css/dashboard.css?v=20261119-admin-action-confirm') }}">
    </head>

    <body>
        <a class="skip-link" href="#main-content">Skip to support review</a>
        <div class="app-shell">
            <aside class="sidebar" aria-label="Administration navigation">
                <a class="brand" href="{{ route('home') }}"><span class="brand-mark" aria-hidden="true">⌖</span><span
                        class="brand-name">fixmy<span>block</span></span></a>
                <nav class="nav-list" aria-label="Administration navigation">
                    <div class="nav-group nav-group-map">
                        <h2 class="nav-group-title">Map</h2><a class="nav-item" href="{{ route('map') }}"><span
                                class="nav-icon" aria-hidden="true">⌖</span>Map</a>
                    </div>
                    <div class="nav-group">
                        <h2 class="nav-group-title">ADMINISTRATION</h2><a class="nav-item"
                            href="{{ route('admin.dashboard') }}"><span class="nav-icon"
                                aria-hidden="true">⌂</span>Admin dashboard</a>
                    </div>
                    <div class="nav-group">
                        <h2 class="nav-group-title">SUPPORT</h2>
                        @if (auth()->user()->hasSupportAccess())
                            <a class="nav-item" href="{{ route('support.index') }}"><span class="nav-icon"
                                    aria-hidden="true">♧</span>Support desk</a>
                        @endif
                        <a class="nav-item active" href="{{ route('admin.support-requests') }}" aria-current="page">
                            <span class="nav-icon" aria-hidden="true">✓</span>Change request review</a>
                    </div>
                    <div class="nav-group nav-group-account">
                        <h2 class="nav-group-title">ACCOUNT</h2><a class="nav-item"
                            href="{{ route('account.settings') }}"><span class="nav-icon" aria-hidden="true">⚙</span>My
                            account</a>
                    </div>
                </nav>
                <div class="sidebar-bottom">
                    <div class="user-card"><span class="avatar"
                            aria-hidden="true">{{ collect(explode(' ', auth()->user()->name))->map(fn($part) => mb_substr($part, 0, 1))->take(2)->join('') }}</span><span
                            class="user-details"><strong>{{ auth()->user()->name }}</strong><small>{{ auth()->user()->is_superadmin ? 'Superadmin' : 'Admin' }}</small></span>
                        <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit"
                                class="more-button" aria-label="Sign out">↪</button></form>
                    </div>
                </div>
            </aside>
            <div class="main-column">
                <header class="topbar">
                    <div class="breadcrumb"><span>Support</span><span aria-hidden="true">/</span><strong>Change request
                            review</strong></div>
                    <div class="topbar-actions"><a class="dashboard-return" href="{{ route('admin.dashboard') }}">←
                            Admin dashboard</a></div>
                </header>
                <main id="main-content" class="content admin-content support-review-content">
                    <section class="page-intro">
                        <div>
                            <p class="eyebrow">ACCOUNT HOLDER CONSENT FIRST</p>
                            <h1>Support change review</h1>
                            <p class="intro-copy">Only requests accepted by the account holder can be applied. Approval
                                updates one allowlisted profile field and records the change.</p>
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
                    <section class="panel support-requests-panel" aria-labelledby="review-requests-title">
                        <div class="panel-heading">
                            <div>
                                <p class="eyebrow">SUPPORT QUEUE</p>
                                <h2 id="review-requests-title">All change requests <span
                                        class="heading-count">{{ $requests->total() }}</span></h2>
                                <p class="section-subtitle">Pending items still need the account holder’s decision.
                                    Accepted items are ready for your review.</p>
                            </div>
                        </div>
                        <div class="support-request-list">
                            @forelse ($requests as $change)
                                <article class="support-request-card">
                                    <div class="support-request-detail">
                                        <strong>{{ $change->targetUser?->name ?? 'Deleted account' }} ·
                                            {{ ucfirst($change->field) }}</strong>
                                        <p><del>{{ $change->old_value ?: 'Empty' }}</del> <span
                                                aria-hidden="true">→</span> <ins>{{ $change->new_value }}</ins></p>
                                        <small>Requested by
                                            {{ $change->supportAgent?->name ?? 'Former support agent' }} ·
                                            {{ $change->created_at->format('M j, Y · H:i') }}</small>
                                        @if ($change->owner_responded_at)
                                            <small>Account holder
                                                {{ $change->status === 'denied' ? 'declined' : 'accepted' }} ·
                                                {{ $change->owner_responded_at->format('M j, Y · H:i') }}</small>
                                            @endif @if ($change->review_note)
                                                <p class="field-hint">{{ $change->review_note }}</p>
                                            @endif
                                    </div>
                                    <span
                                        class="role-pill role-{{ in_array($change->status, ['accepted', 'approved']) ? 'admin' : 'member' }}">{{ ucfirst($change->status) }}</span>
                                    @if ($change->status === 'accepted' && $change->targetUser)
                                        <div class="support-response-actions">
                                            <form method="POST"
                                                action="{{ route('admin.support-requests.approve', $change) }}"
                                                data-confirm-title="Apply this profile change?"
                                                data-confirm-message="Apply the accepted {{ $change->field }} change for {{ $change->targetUser->name }}? This updates their account and records the action."
                                                data-confirm-label="Approve and apply">@csrf @method('PATCH')<button
                                                    type="submit" class="approve-button">Approve and apply</button>
                                            </form>
                                            <form method="POST"
                                                action="{{ route('admin.support-requests.reject', $change) }}"
                                                class="support-reject-form"
                                                data-confirm-title="Decline this profile change?"
                                                data-confirm-message="Decline the accepted {{ $change->field }} change request for {{ $change->targetUser->name }}?"
                                                data-confirm-label="Decline request" data-confirm-tone="danger">@csrf
                                                @method('PATCH')<label class="sr-only"
                                                    for="review-note-{{ $change->id }}">Reason for declining request
                                                    #{{ $change->id }}</label><input
                                                    id="review-note-{{ $change->id }}" name="review_note"
                                                    maxlength="500" placeholder="Optional reason"><button
                                                    type="submit" class="decline-button">Decline</button></form>
                                        </div>
                                    @endif
                                </article>
                            @empty<p class="queue-empty">No support change requests have been made.</p>
                            @endforelse
                        </div>
                        @if ($requests->hasPages())
                            <nav class="database-pagination" aria-label="Support request pages">
                                @if ($requests->onFirstPage())
                                <span aria-disabled="true">← Previous</span>@else<a
                                        href="{{ $requests->previousPageUrl() }}">← Previous</a>
                                @endif
                                <span>
                                    Page {{ $requests->currentPage() }} of {{ $requests->lastPage() }}</span>
                                @if ($requests->hasMorePages())
                                <a href="{{ $requests->nextPageUrl() }}">Next →</a>@else<span
                                        aria-disabled="true">Next →</span>
                                @endif
                            </nav>
                        @endif
                    </section>
                </main>
            </div>
        </div>
        @include('partials.admin-action-confirm')
        @include('partials.login-location-capture')
        <script src="{{ asset('js/admin-action-confirm.js?v=20261119-admin-action-confirm') }}" defer></script>
        <script src="{{ asset('js/theme.js?v=20261119-draggable-settings') }}" defer></script>
    </body>

</html>
