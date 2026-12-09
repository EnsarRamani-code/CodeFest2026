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
        <title>Admin dashboard · FixMyBlock</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link
            href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap"
            rel="stylesheet">
        <link rel="stylesheet" href="{{ asset('css/dashboard.css?v=20261119-account-role-filter') }}">
    </head>

    <body><a class="skip-link" href="#main-content">Skip to main content</a>
        <div class="app-shell">
            <aside class="sidebar" aria-label="Main navigation"><a class="brand" href="{{ route('home') }}"><span
                        class="brand-mark" aria-hidden="true">⌖</span><span
                        class="brand-name">fixmy<span>block</span></span></a>
                <nav class="nav-list" id="dashboard-nav" aria-label="Administration navigation">
                    <div class="nav-group nav-group-map">
                        <h2 class="nav-group-title">Map</h2><a class="nav-item" href="{{ route('map') }}"><span
                                class="nav-icon" aria-hidden="true">⌖</span>Map</a>
                    </div>
                    <div class="nav-group">
                        <h2 class="nav-group-title">EXPLORE</h2><a class="nav-item"
                            href="{{ route('dashboard') }}"><span class="nav-icon" aria-hidden="true">⌂</span>Community
                            overview</a><a class="nav-item" href="{{ route('dashboard') }}#reports"><span
                                class="nav-icon" aria-hidden="true">▤</span>All reports</a>
                    </div>
                    <div class="nav-group nav-group-admin">
                        <h2 class="nav-group-title">ADMINISTRATION</h2><a class="nav-item active" href="#review-queue"
                            aria-current="page"><span class="nav-icon" aria-hidden="true">◉</span>Review queue<span
                                class="nav-count">{{ $pendingReports->count() + $pendingClaims->count() }}</span></a><a
                            class="nav-item" href="#resolution-queue"><span class="nav-icon"
                                aria-hidden="true">✓</span>Fixes to verify<span
                                class="nav-count">{{ $pendingClaims->count() }}</span></a><a class="nav-item"
                            href="#work-updates-queue"><span class="nav-icon" aria-hidden="true">▣</span>Work
                            updates<span class="nav-count">{{ $pendingWorkUpdates->count() }}</span></a><a
                            class="nav-item" href="#shop-queue"><span class="nav-icon" aria-hidden="true">✦</span>Shop
                            requests<span class="nav-count">{{ $pendingOrders->count() }}</span></a><a class="nav-item"
                            href="#people-queue"><span class="nav-icon" aria-hidden="true">♙</span>Account
                            management</a>
                    </div>
                    @if (auth()->user()->hasAdminAccess())
                        <div class="nav-group nav-group-admin">
                            <h2 class="nav-group-title">SUPPORT</h2><a class="nav-item"
                                href="{{ route('admin.support-requests') }}"><span class="nav-icon"
                                    aria-hidden="true">♧</span>Change request review</a>
                        </div>
                    @endif
                    <div class="nav-group nav-group-account">
                        <h2 class="nav-group-title">ACCOUNTS</h2><a class="nav-item"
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
                    <div class="breadcrumb"><span>Administration</span><span aria-hidden="true">/</span><strong>Review
                            queue</strong></div>
                    <div class="topbar-actions"><span class="admin-role-label"><span
                                class="role-dot"></span>{{ auth()->user()->is_superadmin ? 'Superadmin' : 'Administrator' }}</span><a
                            class="dashboard-return" href="{{ route('dashboard') }}"><span
                                aria-hidden="true">←</span>
                            Go to community overview</a><a class="dashboard-return"
                            href="{{ route('admin.database') }}">Open database ↗</a></div>
                </header>
                <main id="main-content" class="content admin-content">
                    <section class="page-intro">
                        <div>
                            <p class="eyebrow">COMMUNITY CARE, WITH ACCOUNTABILITY</p>
                            <h1>Admin dashboard</h1>
                            <p class="intro-copy">Review reports before they go public, verify completed fixes, and
                                look
                                after the community rewards.</p>
                        </div><a class="date-chip admin-balance" href="{{ route('shop.index') }}">150 credits = €1
                            shop
                            value</a>
                    </section>
                    @if (session('success'))
                        <div class="success-banner" role="status"><span
                                aria-hidden="true">✓</span>{{ session('success') }}</div>
                    @endif
                    @if ($errors->any())
                        <div class="form-alert" role="alert">{{ $errors->first() }}</div>
                    @endif
                    <section class="admin-summary-grid" aria-label="Review queue summary">
                        <article class="admin-summary-card"><span class="summary-kicker">REPORTS TO
                                CHECK</span><strong>{{ $pendingReports->count() }}</strong>
                            <p>Private until you approve them.</p>
                        </article>
                        <article class="admin-summary-card"><span class="summary-kicker">FIXES TO
                                VERIFY</span><strong>{{ $pendingClaims->count() }}</strong>
                            <p>Photo evidence submitted by neighbors.</p>
                        </article>
                        <article class="admin-summary-card superadmin-summary"><span class="summary-kicker">REWARD
                                REQUESTS</span><strong>{{ $pendingOrders->count() }}</strong>
                            <p>Pending shop fulfilment decisions.</p>
                        </article>
                    </section>
                    <section class="resolved-cleanup-line" aria-labelledby="resolved-cleanup-title">
                        <div class="resolved-cleanup-copy"><span class="resolved-cleanup-icon"
                                aria-hidden="true">⌫</span>
                            <div>
                                <h2 id="resolved-cleanup-title">Resolved report cleanup</h2>
                                <p>{{ $staleResolvedCount }} resolved
                                    {{ $staleResolvedCount === 1 ? 'report has' : 'reports have' }} had no updates for
                                    at least 10 days. Cleanup also removes attached report and work photos plus related
                                    status records. Activity logs are retained.</p>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('admin.reports.cleanup-resolved') }}"
                            onsubmit="return confirm('Permanently delete all {{ $staleResolvedCount }} resolved reports with no updates in the last 10 days? Related photos and status records will also be deleted. Activity logs will be retained.')">
                            @csrf
                            <button type="submit" class="resolved-cleanup-button" @disabled($staleResolvedCount === 0)>Delete
                                eligible reports <span aria-hidden="true">→</span></button>
                        </form>
                    </section>
                    <section id="review-queue" class="admin-queue-section" aria-labelledby="pending-reports-title">
                        <div class="queue-heading">
                            <div>
                                <p class="eyebrow">PRIVATE REVIEW</p>
                                <h2 id="pending-reports-title">New issue reports <span
                                        class="heading-count">{{ $pendingReports->count() }}</span></h2>
                                <p>Only approved reports appear on the public map. Declined reports remain private to
                                    their reporter and moderators.</p>
                            </div>
                        </div>
                        @if ($pendingReports->isEmpty())
                            <div class="queue-empty"><span aria-hidden="true">✓</span><strong>All caught up</strong>
                                <p>New neighbor reports will show up here for review.</p>
                        </div>@else<div class="review-card-grid">
                                @foreach ($pendingReports as $report)
                                    <article class="review-card">
                                        <div class="review-card-top"><span class="queue-status">Needs
                                                review</span><span
                                                class="review-date">{{ $report->created_at->diffForHumans() }}</span>
                                        </div>
                                        @if ($report->image_path)
                                            <a href="{{ $report->photoUrl() }}" target="_blank"
                                                rel="noopener noreferrer" class="evidence-image-link"><img
                                                    src="{{ $report->photoUrl() }}"
                                                    alt="Photo evidence for {{ $report->title }}"></a>
                                        @endif
                                        <div class="review-card-copy">
                                            <p class="review-category">{{ $report->category }}</p>
                                            <h3>{{ $report->title }}</h3>
                                            <p class="review-description">{{ $report->description }}</p>
                                            <p class="review-location">⌖ {{ $report->address }}</p>
                                            <p class="review-byline">Submitted by
                                                {{ $report->reporter->name ?? $report->reported_by }} ·
                                                {{ $report->latitude }}, {{ $report->longitude }}</p><a
                                                class="review-map-link"
                                                href="https://www.google.com/maps/search/?api=1&query={{ urlencode($report->latitude . ',' . $report->longitude) }}"
                                                target="_blank" rel="noopener noreferrer">Check location in Google
                                                Maps ↗</a>
                                        </div>
                                        <div class="review-actions">
                                            <form method="POST"
                                                action="{{ route('admin.reports.approve', $report) }}">@csrf
                                                @method('PATCH')<button type="submit" class="approve-button">Approve
                                                    & publish <span aria-hidden="true">✓</span><small>Reporter earns 10
                                                        credits</small></button></form>
                                            <form method="POST"
                                                action="{{ route('admin.reports.reject', $report) }}"
                                                class="decline-form">@csrf @method('PATCH')<label class="sr-only"
                                                    for="report-reason-{{ $report->id }}">Reason for declining
                                                    {{ $report->title }}</label><input
                                                    id="report-reason-{{ $report->id }}" name="moderation_note"
                                                    maxlength="500" placeholder="Reason, shown privately to reporter"
                                                    required><button type="submit"
                                                    class="decline-button">Decline</button></form>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        @endif
                    </section>
                    <section id="work-updates-queue" class="admin-queue-section"
                        aria-labelledby="work-updates-title">
                        <div class="queue-heading">
                            <div>
                                <p class="eyebrow">FIELD WORK CHECK</p>
                                <h2 id="work-updates-title">Work updates <span
                                        class="heading-count">{{ $pendingWorkUpdates->count() }}</span></h2>
                                <p>Work administrators attach a current photo when reporting progress or a completed
                                    fix. Approve a verified update to change the public report status.</p>
                            </div>
                        </div>
                        @if ($pendingWorkUpdates->isEmpty())
                            <div class="queue-empty"><span aria-hidden="true">✓</span><strong>No work updates awaiting
                                    review</strong>
                                <p>New photo updates from work administrators will appear here.</p>
                            </div>
                        @else
                            <div class="review-card-grid">
                                @foreach ($pendingWorkUpdates as $workUpdate)
                                    <article class="review-card work-update-card">
                                        <div class="review-card-top"><span
                                                class="queue-status">{{ $workUpdate->status }}</span><time
                                                class="review-date"
                                                datetime="{{ $workUpdate->created_at->toIso8601String() }}">Submitted
                                                {{ $workUpdate->created_at->format('M j, Y · H:i') }}</time></div>
                                        <div class="work-photo-comparison" aria-label="Before and after work photos">
                                            <figure><a href="{{ $workUpdate->report->photoUrl() }}" target="_blank"
                                                    rel="noopener noreferrer" class="evidence-image-link">
                                                    @if ($workUpdate->report->photoUrl())
                                                        <img src="{{ $workUpdate->report->photoUrl() }}"
                                                        alt="Before: reported issue at {{ $workUpdate->report->address }}">@else
                                                        <div class="work-photo-placeholder">No original report photo
                                                        </div>
                                                    @endif
                                                </a>
                                                <figcaption>Before · original report</figcaption>
                                            </figure>
                                            <figure><a href="{{ $workUpdate->photoUrl() }}" target="_blank"
                                                    rel="noopener noreferrer" class="evidence-image-link"><img
                                                        src="{{ $workUpdate->photoUrl() }}"
                                                        alt="{{ $workUpdate->status === 'Resolved' ? 'After' : 'Work in progress' }} photo for {{ $workUpdate->report->title }}"></a>
                                                <figcaption>
                                                    {{ $workUpdate->status === 'Resolved' ? 'After · submitted fix' : 'Work in progress' }}
                                                </figcaption>
                                            </figure>
                                        </div>
                                        <div class="review-card-copy">
                                            <p class="review-category">{{ $workUpdate->report->category }}</p>
                                            <h3>{{ $workUpdate->report->title }}</h3>
                                            <p class="review-location">{{ $workUpdate->report->address }}</p>
                                            <p class="review-byline">Submitted by {{ $workUpdate->submitter->name }} ·
                                                Photo evidence attached</p>
                                        </div>
                                        <div class="review-actions work-update-actions">
                                            <form method="POST"
                                                action="{{ route('admin.work-updates.approve', $workUpdate) }}">@csrf
                                                @method('PATCH')<button type="submit" class="approve-button">Verify
                                                    &amp; update status <span aria-hidden="true">✓</span></button>
                                            </form>
                                            <form method="POST"
                                                action="{{ route('admin.work-updates.reject', $workUpdate) }}"
                                                class="decline-form">@csrf @method('PATCH')<label class="sr-only"
                                                    for="work-update-note-{{ $workUpdate->id }}">Reason for rejecting
                                                    update on {{ $workUpdate->report->title }}</label><input
                                                    id="work-update-note-{{ $workUpdate->id }}" name="review_note"
                                                    maxlength="500" placeholder="Reason, shown privately"
                                                    required><button type="submit"
                                                    class="decline-button">Decline</button></form>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        @endif
                    </section>
                    <section id="resolution-queue" class="admin-queue-section" aria-labelledby="resolution-title">
                        <div class="queue-heading">
                            <div>
                                <p class="eyebrow">CHECK THE FOLLOW-UP</p>
                                <h2 id="resolution-title">Resolution suggestions <span
                                        class="heading-count">{{ $pendingClaims->count() }}</span></h2>
                                <p>Confirm that the reported issue has actually been fixed before changing its public
                                    status.</p>
                            </div>
                        </div>
                        @if ($pendingClaims->isEmpty())
                            <div class="queue-empty compact-empty"><span aria-hidden="true">✦</span><strong>No fixes
                                waiting to be checked</strong></div>@else<div class="review-card-grid">
                                @foreach ($pendingClaims as $claim)
                                    <article class="review-card resolution-review-card">
                                        <div class="review-card-top"><span class="queue-status queue-status-blue">Fix
                                                suggested</span><span
                                                class="review-date">{{ $claim->created_at->diffForHumans() }}</span>
                                        </div><a href="{{ asset('storage/' . $claim->photo_path) }}" target="_blank"
                                            rel="noopener noreferrer" class="evidence-image-link"><img
                                                src="{{ asset('storage/' . $claim->photo_path) }}"
                                                alt="Resolution evidence photo for {{ $claim->report->title }}"></a>
                                        <div class="review-card-copy">
                                            <p class="review-category">{{ $claim->report->category }}</p>
                                            <h3>{{ $claim->report->title }}</h3>
                                            <p class="review-description">{{ $claim->description }}</p>
                                            <p class="review-location">⌖ {{ $claim->report->address }}</p>
                                            <p class="review-byline">Fix reported by {{ $claim->user->name }}</p>
                                        </div>
                                        <div class="review-actions">
                                            <form method="POST"
                                                action="{{ route('admin.resolution.approve', $claim) }}">@csrf
                                                @method('PATCH')<button type="submit" class="approve-button">Confirm
                                                    resolved <span aria-hidden="true">✓</span><small>Reporter earns 10
                                                        credits</small></button></form>
                                            <form method="POST"
                                                action="{{ route('admin.resolution.reject', $claim) }}"
                                                class="decline-form">@csrf @method('PATCH')<label class="sr-only"
                                                    for="claim-reason-{{ $claim->id }}">Reason for declining
                                                    resolution suggestion for {{ $claim->report->title }}</label><input
                                                    id="claim-reason-{{ $claim->id }}" name="moderation_note"
                                                    maxlength="500" placeholder="Reason, shown privately to reporter"
                                                    required><button type="submit" class="decline-button">Not
                                                    yet</button></form>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        @endif
                    </section>
                    <section id="shop-queue" class="admin-queue-section" aria-labelledby="shop-queue-title">
                        <div class="queue-heading">
                            <div>
                                <p class="eyebrow">COMMUNITY CREDITS</p>
                                <h2 id="shop-queue-title">Reward requests <span
                                        class="heading-count">{{ $pendingOrders->count() }}</span></h2>
                                <p>Credits are worth €1 per 150 in the shop. Approve fulfilment or return the credits if
                                    you can’t fulfil the request.</p>
                            </div>
                        </div>
                        @if ($pendingOrders->isEmpty())
                            <div class="queue-empty compact-empty"><span aria-hidden="true">✓</span><strong>No reward
                                requests waiting</strong></div>@else<div class="orders-list">
                                @foreach ($pendingOrders as $order)
                                    <article class="order-card">
                                        <div class="order-badge" aria-hidden="true">✦</div>
                                        <div class="order-copy">
                                            <strong>{{ $order->item->name }}</strong><span>{{ $order->user->name }} ·
                                                {{ $order->credits_spent }} credits ·
                                                €{{ number_format($order->euro_value, 2) }} shop
                                                value</span><small>Requested
                                                {{ $order->created_at->diffForHumans() }}</small>
                                        </div>
                                        <div class="order-actions">
                                            <form method="POST"
                                                action="{{ route('admin.orders.fulfill', $order) }}">@csrf
                                                @method('PATCH')<button class="approve-button small-approve"
                                                    type="submit">Mark fulfilled</button></form>
                                            <form method="POST" action="{{ route('admin.orders.reject', $order) }}">
                                                @csrf @method('PATCH')<button class="decline-button"
                                                    type="submit">Decline & refund</button></form>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        @endif
                    </section>
                    <section id="people-queue" class="panel member-panel" aria-labelledby="members-title">
                        <div class="panel-heading">
                            <div>
                                <p class="eyebrow">ACCOUNT PERMISSIONS</p>
                                <h2 id="members-title">Account management</h2>
                                <p class="section-subtitle">
                                    Admins can edit basic profile details. Only the superadmin can change roles or
                                    remove accounts.
                                </p>
                            </div>
                        </div>
                        <div class="member-filter-controls">
                            <label for="account-role-filter">Show accounts by role</label>
                            <select id="account-role-filter" aria-controls="member-account-table">
                                <option value="all">All roles</option>
                                <option value="member">Members</option>
                                <option value="admin">Admins</option>
                                <option value="support_agent">Support agents</option>
                                <option value="work_admin">Work administrators</option>
                            </select>
                            <span id="account-role-filter-count" role="status" aria-live="polite"></span>
                        </div>
                        <div class="table-scroll">
                            <table class="member-table" id="member-account-table">
                                <thead>
                                    <tr>
                                        <th scope="col">Member</th>
                                        <th scope="col">Role</th>
                                        <th scope="col">Credits</th>
                                        <th scope="col">Joined</th>
                                        <th scope="col">Account actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($users as $member)
                                        <tr
                                            data-account-role="{{ $member->is_superadmin ? 'superadmin' : ($member->is_support_agent ? 'support_agent' : ($member->is_work_admin ? 'work_admin' : ($member->is_admin ? 'admin' : 'member'))) }}">
                                            <td>
                                                <div class="member-identity"><span class="member-avatar"
                                                        aria-hidden="true">{{ collect(explode(' ', $member->name))->map(fn($part) => mb_substr($part, 0, 1))->take(2)->join('') }}</span><span><strong>{{ $member->name }}</strong><small>{{ $member->email }}</small></span>
                                                </div>
                                            </td>
                                            <td>
                                                @if ($member->is_superadmin)
                                                    <span class="role-pill role-superadmin">✦ Superadmin</span>
                                                @elseif($member->is_support_agent)
                                                    <span class="role-pill role-admin">♧ Support agent</span>
                                                @elseif($member->is_work_admin)
                                                    <span class="role-pill role-admin">▣ Work administrator</span>
                                                @elseif($member->is_admin)
                                                <span class="role-pill role-admin">✓ Admin</span>@else<span
                                                        class="role-pill role-member">Member</span>
                                                @endif
                                            </td>
                                            <td>{{ number_format($member->credit_balance) }}</td>
                                            <td class="member-date">{{ $member->created_at->format('M j, Y') }}</td>
                                            <td>
                                                <div
                                                    class="account-admin-actions {{ $canManageAdmins && !$member->is_superadmin ? 'has-role-actions' : '' }}">
                                                    @if (!$member->is_superadmin)
                                                        <a class="role-action grant-admin"
                                                            href="{{ route('admin.users.edit', $member) }}">Edit
                                                            account</a>
                                                    @else
                                                        <span class="protected-role">Protected owner account</span>
                                                    @endif
                                                    @if ($canManageAdmins && !$member->is_superadmin)
                                                        <form method="POST"
                                                            action="{{ route('admin.users.support-role', $member) }}"
                                                            data-confirm-title="{{ $member->is_support_agent ? 'Remove support agent role?' : 'Make support agent?' }}"
                                                            data-confirm-message="{{ $member->is_support_agent ? 'Remove support agent access for ' . $member->name . '?' : 'Give ' . $member->name . ' access to the support desk?' }}"
                                                            data-confirm-label="{{ $member->is_support_agent ? 'Remove role' : 'Make support agent' }}">
                                                            @csrf @method('PATCH')<input type="hidden"
                                                                name="is_support_agent"
                                                                value="{{ $member->is_support_agent ? '0' : '1' }}"><button
                                                                type="submit"
                                                                class="role-action {{ $member->is_support_agent ? 'remove-admin' : 'grant-admin' }}">{{ $member->is_support_agent ? 'Remove support agent' : 'Make support agent' }}</button>
                                                        </form>
                                                        <form method="POST"
                                                            action="{{ route('admin.users.role', $member) }}"
                                                            data-confirm-title="{{ $member->is_admin ? 'Remove admin access?' : 'Make this person an admin?' }}"
                                                            data-confirm-message="{{ $member->is_admin ? 'Remove community admin access for ' . $member->name . '?' : 'Give ' . $member->name . ' permission to administer the community?' }}"
                                                            data-confirm-label="{{ $member->is_admin ? 'Remove admin access' : 'Make admin' }}">
                                                            @csrf @method('PATCH')<input type="hidden"
                                                                name="is_admin"
                                                                value="{{ $member->is_admin ? '0' : '1' }}"><button
                                                                type="submit"
                                                                class="role-action {{ $member->is_admin ? 'remove-admin' : 'grant-admin' }}">{{ $member->is_admin ? 'Remove admin access' : 'Make admin' }}</button>
                                                        </form>
                                                        <form method="POST"
                                                            action="{{ route('admin.users.work-role', $member) }}"
                                                            data-confirm-title="{{ $member->is_work_admin ? 'Remove work administrator role?' : 'Make work administrator?' }}"
                                                            data-confirm-message="{{ $member->is_work_admin ? 'Remove work update access for ' . $member->name . '?' : 'Allow ' . $member->name . ' to submit work progress and completion updates?' }}"
                                                            data-confirm-label="{{ $member->is_work_admin ? 'Remove role' : 'Make work administrator' }}">
                                                            @csrf @method('PATCH')<input type="hidden"
                                                                name="is_work_admin"
                                                                value="{{ $member->is_work_admin ? '0' : '1' }}"><button
                                                                type="submit"
                                                                class="role-action {{ $member->is_work_admin ? 'remove-admin' : 'grant-admin' }}">{{ $member->is_work_admin ? 'Remove work admin' : 'Make work administrator' }}</button>
                                                        </form>
                                                        <form method="POST"
                                                            action="{{ route('admin.users.destroy', $member) }}"
                                                            data-confirm-title="Delete this account?"
                                                            data-confirm-message="Delete {{ $member->name }}’s account? Their approved reports will be anonymized. This cannot be undone."
                                                            data-confirm-label="Delete account"
                                                            data-confirm-tone="danger">
                                                            @csrf @method('DELETE')<button type="submit"
                                                                class="role-action delete-account-action">Delete
                                                                account</button></form>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @empty<tr>
                                            <td colspan="5" class="empty-table">No accounts yet.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="member-panel-footer"><span>Admin permissions are checked on every protected
                                request.</span><span>Superadmin access cannot be removed here.</span></div>
                    </section>
                    <footer class="page-footer"><span>FixMyBlock community administration</span><span>Review
                            thoughtfully; private rejection notes go back to the reporter.</span></footer>
                </main>
            </div>
        </div>
        <script>
            (() => {
                const filter = document.getElementById('account-role-filter');
                const count = document.getElementById('account-role-filter-count');
                const rows = Array.from(document.querySelectorAll('#member-account-table tbody tr[data-account-role]'));
                const applyFilter = () => {
                    const role = filter.value;
                    let visible = 0;
                    rows.forEach(row => {
                        const show = role === 'all' || row.dataset.accountRole === role;
                        row.hidden = !show;
                        if (show) visible++;
                    });
                    count.textContent = `Showing ${visible} of ${rows.length} accounts`;
                };
                filter?.addEventListener('change', applyFilter);
                if (filter && count) applyFilter();
            })();
            document.querySelectorAll('#dashboard-nav a[href^="#"]').forEach(link => link.addEventListener('click', () => {
                document.querySelectorAll('#dashboard-nav a').forEach(item => {
                    item.classList.remove('active');
                    item.removeAttribute('aria-current')
                });
                link.classList.add('active');
                link.setAttribute('aria-current', 'page')
            }));
        </script>
        @include('partials.admin-action-confirm')
        @include('partials.login-location-capture')
        <script src="{{ asset('js/admin-action-confirm.js?v=20261119-admin-action-confirm') }}" defer></script>
        <script src="{{ asset('js/theme.js?v=20261119-draggable-settings') }}" defer></script>
    </body>

</html>
