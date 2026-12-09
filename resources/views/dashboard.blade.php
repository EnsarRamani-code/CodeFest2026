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
        <meta name="description" content="FixMyBlock community overview — see local reports and their progress.">
        <title>Community overview · FixMyBlock</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link
            href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap"
            rel="stylesheet">
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
            integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
        <link rel="stylesheet" href="{{ asset('css/dashboard.css?v=20261119-report-before-after') }}">
    </head>

    <body>
        <a class="skip-link" href="#main-content">Skip to main content</a>
        <div class="app-shell {{ $mapOnly ? 'map-only-shell' : '' }}">
            <aside class="sidebar" aria-label="Main navigation">
                <div class="sidebar-header">
                    <a class="brand" href="{{ route('home') }}" aria-label="FixMyBlock home">
                        <span class="brand-mark" aria-hidden="true"><svg viewBox="0 0 32 32" fill="none">
                                <path
                                    d="M16 3.5c-6.35 0-11.5 4.98-11.5 11.12C4.5 23.04 16 29 16 29s11.5-5.96 11.5-14.38C27.5 8.48 22.35 3.5 16 3.5Z"
                                    fill="currentColor" />
                                <path d="M16 9v12m-6-6h12" stroke="#fff" stroke-width="2.5" stroke-linecap="round" />
                            </svg></span>
                        <span class="brand-name">fixmy<span>block</span></span>
                    </a>
                </div>
                <div class="workspace-label">COMMUNITY</div>
                <nav class="nav-list" id="dashboard-nav" aria-label="Main navigation">
                    <div class="nav-group nav-group-map">
                        <h2 class="nav-group-title">Map</h2><a class="nav-item {{ $mapOnly ? 'active' : '' }}"
                            href="{{ route('map') }}"
                            @if ($mapOnly) aria-current="page" @endif><span class="nav-icon"
                                aria-hidden="true">⌖</span>Map</a>
                    </div>
                    @if (auth()->check() && auth()->user()->hasAdminAccess())
                        <div class="nav-group">
                        <h2 class="nav-group-title">EXPLORE</h2>
                        <a class="nav-item {{ $mapOnly ? '' : 'active' }}" href="{{ route('dashboard') }}"
                            @unless ($mapOnly) aria-current="page" @endunless
                            data-section="overview"><span class="nav-icon" aria-hidden="true">⌂</span>Community
                            overview</a>
                        <a class="nav-item" href="{{ route('dashboard') }}#reports" data-section="reports"><span
                                class="nav-icon" aria-hidden="true">▤</span>All reports<span
                                class="nav-count">{{ $totalCount }}</span></a>
                        <div class="nav-group nav-group-admin">
                            <h2 class="nav-group-title">ADMINISTRATION</h2>
                            <a class="nav-item" href="{{ route('admin.dashboard') }}"><span class="nav-icon"
                                    aria-hidden="true">♙</span>Moderation & access</a>
                        </div>
                    </div>
                    @endif
                    @if (auth()->check() && auth()->user()->hasSupportAccess())
                        <div class="nav-group nav-group-admin">
                            <h2 class="nav-group-title">SUPPORT</h2><a class="nav-item"
                                href="{{ route('support.index') }}"><span class="nav-icon"
                                    aria-hidden="true">♧</span>Support desk</a>
                        </div>
                    @endif
                    @if (auth()->check() && auth()->user()->hasWorkAdminAccess())
                        <div class="nav-group nav-group-admin">
                            <h2 class="nav-group-title">FIELD TEAM</h2><a class="nav-item"
                                href="{{ route('work-admin.index') }}"><span class="nav-icon"
                                    aria-hidden="true">▣</span>Work updates</a>
                        </div>
                    @endif
                    @auth
                        <div class="nav-group nav-group-account">
                            <h2 class="nav-group-title">YOUR ACCOUNT</h2>
                            <a class="nav-item" href="{{ route('account.settings') }}"><span class="nav-icon"
                                    aria-hidden="true">⚙</span>Account settings</a><a class="nav-item"
                                href="{{ route('my-reports') }}"><span class="nav-icon" aria-hidden="true">◷</span>My
                                contributions</a>
                            <a class="nav-item" href="{{ route('shop.index') }}"><span class="nav-icon"
                                    aria-hidden="true">✦</span>Rewards shop<span
                                    class="nav-count">{{ auth()->user()->credit_balance }}</span></a>
                        </div>
                    @endauth
                </nav>
                <div class="sidebar-bottom">
                    <div class="user-card"><span class="avatar"
                            aria-hidden="true">{{ auth()->check() ? collect(explode(' ', auth()->user()->name))->map(fn($part) => mb_substr($part, 0, 1))->take(2)->join('') : 'FM' }}</span><span
                            class="user-details"><strong>{{ auth()->user()->name ?? 'Community team' }}</strong><small>{{ auth()->check() ? auth()->user()->email : 'Neighborhood view' }}</small></span>@auth
                            <button type="button" class="more-button" aria-label="Sign out" aria-haspopup="dialog"
                            data-open-logout>↪</button>@else<a class="sidebar-signin"
                            href="{{ route('login') }}">Sign in</a>@endauth
                    </div>
                </div>
            </aside>

            <div class="main-column">
                <header class="topbar">
                    <div class="breadcrumb"><span>Community</span><span
                            aria-hidden="true">/</span><strong>{{ $mapOnly ? 'Map' : 'Community overview' }}</strong>
                    </div>
                    <div class="topbar-actions">
                        @if ($mapOnly)
                            <a class="dashboard-return" href="{{ route('dashboard') }}">Community
                            overview</a>@else<a class="dashboard-return" href="{{ route('map') }}">Full-screen
                                map</a>
                        @endif @auth<a class="credit-top-link"
                            href="{{ route('shop.index') }}"><span aria-hidden="true">✦</span>
                            {{ number_format(auth()->user()->credit_balance) }} credits</a><a class="account-top-link"
                            href="{{ route('my-reports') }}">My reports</a><a class="report-button"
                            href="{{ route('reports.create') }}"><span aria-hidden="true">＋</span> New
                        report</a>@else<a class="report-button" href="{{ route('login') }}"><span
                            aria-hidden="true">＋</span> Sign in to report</a>@endauth
                </div>
            </header>
            <main id="main-content" class="content">
                @if (session('admin_access_error'))
                    <div class="form-alert" role="status">{{ session('admin_access_error') }}</div>
                @endif
                @if (session('success'))
                    <div class="success-banner" role="status"><span
                            aria-hidden="true">✓</span>{{ session('success') }}</div>
                @endif
                @unless ($mapOnly)
                    <section class="page-intro" aria-labelledby="page-title">
                        <div>
                            <p class="eyebrow">YOUR NEIGHBORHOOD, IN THE LOOP</p>
                            <h1 id="page-title">Good morning, neighbor</h1>
                            <p class="intro-copy">Small fixes make a big difference. Use the map control to center on
                                your location; your coordinates stay in this browser.</p>
                        </div>
                        <div class="date-chip">Community snapshot <strong>{{ now()->format('M j, Y') }}</strong></div>
                    </section>

                    <section class="stats-grid" aria-label="Community report summary">
                        <article class="stat-card">
                            <div class="stat-top"><span class="stat-label">All reports</span></div>
                            <div class="stat-value">{{ $totalCount }}<span class="stat-context">in this area</span>
                            </div>
                            <div class="stat-foot">Community submitted</div>
                        </article>
                        <article class="stat-card">
                            <div class="stat-top"><span class="stat-label">Needs attention</span></div>
                            <div class="stat-value">{{ $openCount }}<span class="stat-context">open issues</span>
                            </div>
                            <div class="stat-foot">Awaiting a response</div>
                        </article>
                        <article class="stat-card">
                            <div class="stat-top"><span class="stat-label">Being worked on</span></div>
                            <div class="stat-value">{{ $progressCount }}<span class="stat-context">in progress</span>
                            </div>
                            <div class="stat-foot">Work underway</div>
                        </article>
                        <article class="stat-card">
                            <div class="stat-top"><span class="stat-label">Resolved</span></div>
                            <div class="stat-value">{{ $resolvedCount }}<span class="stat-context">fixed so
                                    far</span></div>
                            <div class="stat-foot">Resolved by the community</div>
                        </article>
                    </section>

                    <section class="analytics-grid" aria-label="Report activity and resolution comparison">
                        <article class="panel analytics-panel trend-panel" aria-labelledby="trend-title">
                            <div class="panel-heading">
                                <div>
                                    <h2 id="trend-title">Issue progress</h2>
                                    <p class="section-subtitle">Reports entering each status per day over the last 7
                                        days.</p>
                                </div><span class="chart-period">LAST 7 DAYS</span>
                            </div>
                            <div class="trend-chart-wrap"><svg id="trend-chart" viewBox="0 0 640 205" role="img"
                                    aria-labelledby="trend-svg-title trend-svg-desc">
                                    <title id="trend-svg-title">Daily report status trend</title>
                                    <desc id="trend-svg-desc">Daily counts of reports that entered the needs attention,
                                        in progress, and resolved statuses over the last seven days.</desc>
                                </svg></div>
                            <div class="chart-legend"><span><i class="chart-dot reported"></i>Needs
                                    attention</span><span><i class="chart-dot progress"></i>In progress</span><span><i
                                        class="chart-dot resolved"></i>Resolved</span></div>
                            <div class="chart-data-table-wrap">
                                <table class="chart-data-table">
                                    <caption>Reports entering each status per day</caption>
                                    <thead>
                                        <tr>
                                            <th>Day</th>
                                            <th>Needs attention</th>
                                            <th>In progress</th>
                                            <th>Resolved</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($trend as $point)
                                            <tr>
                                                <th scope="row">{{ $point['date'] }}</th>
                                                <td>{{ $point['reported'] }}</td>
                                                <td>{{ $point['progress'] }}</td>
                                                <td>{{ $point['resolved'] }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </article>
                        <article class="panel analytics-panel resolution-panel" aria-labelledby="resolution-title">
                            <div class="panel-heading">
                                <div>
                                    <h2 id="resolution-title">Resolution progress</h2>
                                    <p class="section-subtitle">Resolved share of reports created during each week,
                                        measured at that week’s end or current time.</p>
                                </div>
                            </div>
                            <div class="donut-comparison">
                                @foreach (['before' => $comparison['before']['label'], 'after' => $comparison['after']['label']] as $key => $label)
                                    <div class="donut-item"><span class="donut-label">{{ $label }}</span><span
                                            class="donut-range">{{ $comparison[$key]['range'] }}</span>
                                        <div class="donut" data-percentage="{{ $comparison[$key]['percentage'] }}"
                                            role="img"
                                            aria-label="{{ $comparison[$key]['percentage'] }} percent resolved, {{ $comparison[$key]['resolved'] }} of {{ $comparison[$key]['total'] }} reports">
                                            <div class="donut-center">
                                                <strong>{{ $comparison[$key]['percentage'] }}%</strong><span>resolved</span>
                                            </div>
                                        </div>
                                        <p><strong>{{ $comparison[$key]['resolved'] }}</strong> resolved ·
                                            {{ $comparison[$key]['total'] }} total reports</p>
                                    </div>
                                @endforeach
                            </div>
                            <div class="resolution-change" role="status"><span>Resolved share changed by
                                    <strong>{{ $comparison['after']['percentage'] - $comparison['before']['percentage'] > 0 ? '+' : '' }}{{ $comparison['after']['percentage'] - $comparison['before']['percentage'] }}
                                        percentage points</strong> compared with last week.</span></div>
                            <p class="chart-footnote">Each fraction uses only reports created during the labeled week.
                                Last week shows their status at Sunday’s close; this week shows their latest status.</p>
                        </article>
                    </section>
                @endunless

                <section class="map-panel panel" id="map-section" aria-labelledby="map-title">
                    <div class="panel-heading">
                        <div>
                            <div class="heading-title-row">
                                <h2 id="map-title">Map</h2>
                            </div>
                            <p class="section-subtitle">Every report in this community, all in one place.</p>
                        </div>
                    </div>
                    <div class="map-layout">
                        <div class="map-wrap">
                            <div id="issue-map" role="region"
                                aria-label="Interactive map of community reports and your current location"
                                tabindex="0"></div><button type="button" id="map-locate-me"
                                class="map-locate-button"><span aria-hidden="true">◎</span> Go to my
                                location</button>
                            <div id="map-location-message" class="map-location-message" role="status"
                                aria-live="polite" hidden><span data-location-message-text></span><button
                                    type="button" class="map-location-dismiss" data-dismiss-map-location
                                    aria-label="Remove your location from the map" title="Remove my location"
                                    hidden>&times;</button></div>
                            <div class="map-attribution-note">Map data © OpenStreetMap contributors</div>
                        </div>
                        <aside class="map-sidebar" aria-label="Mapped reports and status summary">
                            <div class="map-summary"><span class="summary-kicker">ON THE
                                    MAP</span><strong>{{ $reports->count() }} <span>mapped reports</span></strong>
                                <p>{{ $mapOnly ? 'Approved community reports in this area.' : 'Reports matching your current filters.' }}
                                </p>
                            </div>
                            <div class="map-legend">
                                <h3>Report status</h3>
                                <div><span class="legend-dot reported"></span>Reported <span
                                        class="legend-count">{{ $reports->where('status', 'Reported')->count() }}</span>
                                </div>
                                <div><span class="legend-dot progress"></span>In progress <span
                                        class="legend-count">{{ $reports->where('status', 'In progress')->count() }}</span>
                                </div>
                                <div><span class="legend-dot resolved"></span>Resolved <span
                                        class="legend-count">{{ $reports->where('status', 'Resolved')->count() }}</span>
                                </div>
                            </div>
                            <div class="map-accessible-list" aria-labelledby="mapped-reports-title">
                                <h3 id="mapped-reports-title">Mapped reports</h3>
                                <p class="sr-only">This list provides the same mapped locations available on the
                                    interactive map.</p>
                                <ul id="map-report-list">
                                    @forelse($reports as $report)
                                        <li><button type="button" class="map-list-button"
                                                data-report-id="{{ $report->id }}"><span
                                                    class="legend-dot {{ $report->status === 'Resolved' ? 'resolved' : ($report->status === 'In progress' ? 'progress' : 'reported') }}"
                                                    aria-hidden="true"></span><span
                                                    class="map-list-title">{{ $report->title }}</span><span
                                                    class="map-list-status">{{ $report->status }}</span><span
                                                    class="sr-only">, {{ $report->address }}</span></button></li>
                                    @empty<li class="empty-note">No reports match these filters.</li>
                                    @endforelse
                                </ul>
                            </div>
                        </aside>
                    </div>
                </section>

                @unless ($mapOnly)
                    <section class="reports-panel panel" id="reports" aria-labelledby="reports-title">
                        <div class="panel-heading reports-heading">
                            <div>
                                <h2 id="reports-title">Community reports <span
                                        class="heading-count">{{ $reports->count() }}</span></h2>
                                <p class="section-subtitle">Recent updates from your neighbors.</p>
                            </div>
                            <form class="filter-form" action="{{ route('dashboard') }}#reports" method="GET"
                                role="search"><label class="sr-only" for="report-search">Search reports</label><span
                                    class="search-icon" aria-hidden="true">⌕</span><input id="report-search"
                                    name="q" type="search" placeholder="Search reports…"
                                    value="{{ $filters['q'] ?? '' }}"><label class="sr-only"
                                    for="status-filter">Filter by status</label><select id="status-filter"
                                    name="status">
                                    <option>All reports</option>
                                    @foreach (['Reported', 'In progress', 'Resolved'] as $status)
                                        <option value="{{ $status }}" @selected(($filters['status'] ?? 'All reports') === $status)>
                                            {{ $status }}</option>
                                    @endforeach
                                </select>
                                <label class="sr-only" for="category-filter">Filter by category</label><select
                                    id="category-filter" name="category">
                                    <option>All categories</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category }}" @selected(($filters['category'] ?? 'All categories') === $category)>
                                            {{ $category }}</option>
                                    @endforeach
                                </select>
                                <button class="filter-submit" type="submit">Filter</button>
                            </form>
                        </div>
                        <div class="table-scroll">
                            <table>
                                <thead>
                                    <tr>
                                        <th scope="col">Report</th>
                                        <th scope="col">Category</th>
                                        <th scope="col">Location</th>
                                        <th scope="col">Distance</th>
                                        <th scope="col">Photo</th>
                                        <th scope="col">Reported by</th>
                                        <th scope="col">Status</th>
                                        <th scope="col">Priority</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($reports as $report)
                                        <tr class="report-row" data-report-id="{{ $report->id }}"
                                            data-latitude="{{ $report->latitude }}"
                                            data-longitude="{{ $report->longitude }}">
                                            <td><button class="report-title-button" type="button"
                                                    data-report-id="{{ $report->id }}"><span
                                                        class="report-symbol {{ $report->status === 'Resolved' ? 'symbol-green' : ($report->status === 'In progress' ? 'symbol-blue' : 'symbol-amber') }}"
                                                        aria-hidden="true">{{ $report->category === 'Accessibility' ? '♿' : ($report->category === 'Roads & paths' ? '⌁' : ($report->category === 'Street lighting' ? '☼' : '✳')) }}</span><span
                                                        class="report-name"><strong>{{ $report->title }}</strong><small>{{ $report->created_at->diffForHumans() }}</small></span></button>
                                            </td>
                                            <td><span class="category-text">{{ $report->category }}</span></td>
                                            <td><a class="location-link"
                                                    href="https://www.google.com/maps/search/?api=1&query={{ urlencode($report->latitude . ',' . $report->longitude) }}"
                                                    target="_blank" rel="noopener noreferrer">{{ $report->address }}
                                                    <span class="sr-only">(opens in Google Maps in a new
                                                        tab)</span></a></td>
                                            <td class="report-distance-cell" data-distance-cell>Getting location…</td>
                                            <td>
                                                @if ($report->image_path)
                                                    <a class="photo-thumb-link" href="{{ $report->photoUrl() }}"
                                                        target="_blank" rel="noopener noreferrer"><img
                                                            class="report-thumb" src="{{ $report->photoUrl() }}"
                                                            alt="Photo for {{ $report->title }}"><span
                                                            class="sr-only">Open report photo in a new
                                                        tab</span></a>@else<span class="no-photo">No photo</span>
                                                @endif
                                            </td>
                                            <td><span class="reporter"><span class="mini-avatar"
                                                        aria-hidden="true">{{ collect(explode(' ', $report->reported_by))->map(fn($part) => mb_substr($part, 0, 1))->join('') }}</span>{{ $report->reported_by }}</span>
                                            </td>
                                            <td><span
                                                    class="status-pill {{ $report->status === 'Resolved' ? 'status-resolved' : ($report->status === 'In progress' ? 'status-progress' : 'status-reported') }}"><span
                                                        aria-hidden="true"></span>{{ $report->status }}</span></td>
                                            <td><span
                                                    class="priority priority-{{ strtolower($report->priority) }}"><span
                                                        aria-hidden="true">{{ $report->priority === 'High' ? '↑' : ($report->priority === 'Low' ? '↓' : '•') }}</span>{{ $report->priority }}</span>
                                            </td>
                                        </tr>
                                    @empty<tr>
                                            <td colspan="8" class="empty-table">No reports found. Try changing your
                                                search or filters.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="table-footer"><span id="report-table-count"
                                aria-live="polite">{{ $reports->count() ? 'Showing 1–' . min(20, $reports->count()) . ' of ' . $reports->count() . ' matching reports' : 'Showing 0 matching reports' }}</span>
                            <nav class="report-pagination" id="report-pagination" aria-label="Report table pages">
                                <button type="button" id="report-page-previous" class="secondary-small-button"
                                    disabled>Previous</button><span id="report-page-status" aria-live="polite">Page 1
                                    of {{ max(1, (int) ceil($reports->count() / 20)) }}</span><button type="button"
                                    id="report-page-next" class="secondary-small-button"
                                    @disabled($reports->count() <= 20)>Next</button></nav><a href="{{ route('dashboard') }}"
                                class="reset-link">Clear filters <span aria-hidden="true">↗</span></a>
                        </div>
                    </section>
                    <footer class="page-footer"><span>Built for neighbors, by neighbors.</span><span>Map shows reports
                            currently recorded in this demo dataset.</span></footer>
                @endunless
            </main>
        </div>
    </div>
    <dialog id="report-dialog" class="report-dialog" aria-labelledby="dialog-title">
        <form method="dialog" class="dialog-close-row"><button class="dialog-close"
                aria-label="Close report details">×</button></form>
        <div id="dialog-content"></div>
    </dialog>
    @auth
        <dialog id="logout-confirm-dialog" class="logout-confirm-dialog" aria-labelledby="logout-confirm-title"
            aria-describedby="logout-confirm-description">
            <div class="logout-confirm-mark" aria-hidden="true">↪</div>
            <p class="eyebrow">YOUR ACCOUNT</p>
            <h2 id="logout-confirm-title">Sign out of FixMyBlock?</h2>
            <p id="logout-confirm-description">You can sign back in any time to follow your reports and community
                updates.</p>
            <div class="logout-confirm-actions">
                <button type="button" class="logout-cancel-button" data-close-logout autofocus>Stay signed
                    in</button>
                <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit"
                        class="logout-submit-button">Sign out</button></form>
            </div>
        </dialog>
    @endauth
    <script>
        window.communityReports = @json($reports->values());
        window.reportTrend = @json($trend);
        window.resolutionComparison = @json($comparison);
        window.canSuggestResolution = @json(auth()->check());
        window.resolutionUrlTemplate = @json(url('/reports/__REPORT_ID__/resolution-claims/create'));
        window.loginUrl = @json(route('login'));
    </script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script src="{{ asset('js/dashboard.js?v=20261119-all-map-zoom') }}" defer></script>
    <script>
        (() => {
            const dialog = document.getElementById('logout-confirm-dialog');
            const openButton = document.querySelector('[data-open-logout]');
            const closeButton = dialog?.querySelector('[data-close-logout]');
            if (!dialog || !openButton || !closeButton) return;
            openButton.addEventListener('click', () => dialog.showModal());
            closeButton.addEventListener('click', () => dialog.close());
            dialog.addEventListener('click', event => {
                if (event.target === dialog) dialog.close();
            });
        })();
    </script>
    @include('partials.login-location-capture')
    <script src="{{ asset('js/theme.js?v=20261119-draggable-settings') }}" defer></script>
</body>

</html>
