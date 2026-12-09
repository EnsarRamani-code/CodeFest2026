<!DOCTYPE html>
<html lang="en">

    <head>
        <script>
            (function() {
                try {
                    var saved = localStorage.getItem('fixmyblock-theme');
                    document.documentElement.dataset.theme = saved || (matchMedia('(prefers-color-scheme: dark)').matches ?
                        'dark' : 'light')
                } catch (e) {
                    document.documentElement.dataset.theme = 'light'
                }
            })();
        </script>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <meta name="theme-color" content="#f6f7f5">
        <meta name="description" content="Explore community issue reports on the FixMyBlock map.">
        <title>Community map · FixMyBlock</title>
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
            integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
        <link rel="stylesheet" href="{{ asset('css/dashboard.css?v=20261119-report-before-after') }}">
    </head>

    <body class="full-screen-map-page">
        <div class="app-shell map-app-shell sidebar-collapsed">
            <aside class="sidebar" aria-label="Main navigation">
                <div class="sidebar-header"><a class="brand" href="{{ route('home') }}"
                        aria-label="FixMyBlock home"><span class="brand-mark" aria-hidden="true">⌖</span><span
                            class="brand-name">fixmy<span>block</span></span></a></div>
                <div class="workspace-label">COMMUNITY</div>
                <nav class="nav-list" aria-label="Main navigation">
                    <div class="nav-group nav-group-map">
                        <h2 class="nav-group-title">Map</h2><a class="nav-item active" href="{{ route('map') }}"
                            aria-current="page"><span class="nav-icon" aria-hidden="true">⌖</span>Map</a>
                    </div>
                    @auth
                        @if (auth()->user()->hasAdminAccess())
                            <div class="nav-group">
                                <h2 class="nav-group-title">EXPLORE</h2><a class="nav-item"
                                    href="{{ route('dashboard') }}"><span class="nav-icon" aria-hidden="true">⌂</span>Community
                                    overview</a>
                            </div>
                            <div class="nav-group nav-group-admin">
                                <h2 class="nav-group-title">ADMINISTRATION</h2><a class="nav-item"
                                    href="{{ route('admin.dashboard') }}"><span class="nav-icon"
                                        aria-hidden="true">♙</span>Admin dashboard</a>
                            </div>
                        @endif
                        @if (auth()->user()->hasSupportAccess())
                            <div class="nav-group nav-group-admin">
                                <h2 class="nav-group-title">SUPPORT</h2><a class="nav-item"
                                    href="{{ route('support.index') }}"><span class="nav-icon"
                                        aria-hidden="true">♧</span>Support desk</a>
                            </div>
                        @endif
                        @if (auth()->user()->hasWorkAdminAccess())
                            <div class="nav-group nav-group-admin">
                                <h2 class="nav-group-title">FIELD TEAM</h2><a class="nav-item"
                                    href="{{ route('work-admin.index') }}"><span class="nav-icon"
                                        aria-hidden="true">▣</span>Work updates</a>
                            </div>
                        @endif
                        <div class="nav-group nav-group-account">
                            <h2 class="nav-group-title">YOUR ACCOUNT</h2><a class="nav-item"
                                href="{{ route('reports.create') }}"><span class="nav-icon"
                                    aria-hidden="true">＋</span>Report a problem</a><a class="nav-item"
                                href="{{ route('my-reports') }}"><span class="nav-icon" aria-hidden="true">◷</span>My
                                contributions</a><a class="nav-item" href="{{ route('account.settings') }}"><span
                                    class="nav-icon" aria-hidden="true">⚙</span>Account settings</a><a class="nav-item"
                                href="{{ route('shop.index') }}"><span class="nav-icon" aria-hidden="true">✦</span>Rewards
                                shop</a>
                        </div>
                    @else
                        <div class="nav-group nav-group-account">
                            <h2 class="nav-group-title">YOUR ACCOUNT</h2><a class="nav-item"
                                href="{{ route('login') }}"><span class="nav-icon" aria-hidden="true">↪</span>Sign in</a><a
                                class="nav-item" href="{{ route('register') }}"><span class="nav-icon"
                                    aria-hidden="true">＋</span>Create account</a>
                        </div>
                    @endauth
                </nav>
                <div class="sidebar-bottom">
                    <div class="user-card"><span class="avatar"
                            aria-hidden="true">{{ auth()->check() ? collect(explode(' ', auth()->user()->name))->map(fn($part) => mb_substr($part, 0, 1))->take(2)->join('') : 'FM' }}</span><span
                            class="user-details"><strong>{{ auth()->user()->name ?? 'Community team' }}</strong><small>{{ auth()->check() ? auth()->user()->email : 'Neighborhood view' }}</small></span>@auth<button
                                type="button" class="more-button" aria-label="Sign out" aria-haspopup="dialog"
                            data-open-map-logout>↪</button>@endauth
                    </div>
                </div>
            </aside>
            <div class="main-column">
                <main class="map-wrap full-screen-map-wrap" aria-label="Community issue map">
                    <div id="issue-map" role="region" aria-label="Interactive map of approved community reports"
                        tabindex="0"></div>
                    <div class="map-action-controls"><button type="button" id="map-locate-me"
                            class="map-locate-button"><span aria-hidden="true">◎</span> Go to my location</button><a
                            class="map-report-button"
                            href="{{ auth()->check() ? route('reports.create') : route('login') }}"><span
                                aria-hidden="true">＋</span>
                            {{ auth()->check() ? 'New report' : 'Sign in to report' }}</a></div>
                    <div id="map-location-message" class="map-location-message" role="status" aria-live="polite"
                        hidden><span data-location-message-text></span><button type="button"
                            class="map-location-dismiss" data-dismiss-map-location
                            aria-label="Remove your location from the map" title="Remove my location"
                            hidden>&times;</button></div>
                </main>
            </div>
        </div>
        @auth
            <dialog id="map-logout-confirm" class="logout-confirm-dialog" aria-labelledby="map-logout-title"
                aria-describedby="map-logout-description">
                <div class="logout-confirm-mark" aria-hidden="true">↪</div>
                <p class="eyebrow">YOUR ACCOUNT</p>
                <h2 id="map-logout-title">Sign out of FixMyBlock?</h2>
                <p id="map-logout-description">You can sign back in any time to follow your reports and community updates.
                </p>
                <div class="logout-confirm-actions"><button type="button" class="logout-cancel-button"
                        data-close-map-logout>Stay signed in</button>
                    <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit"
                            class="logout-submit-button">Sign out</button></form>
                </div>
            </dialog>
        @endauth
        <dialog id="report-dialog" class="report-dialog" aria-labelledby="dialog-title">
            <form method="dialog" class="dialog-close-row"><button class="dialog-close"
                    aria-label="Close report details">×</button></form>
            <div id="dialog-content"></div>
        </dialog>
        <script>
            window.fullScreenMap = true;
            window.communityReports = @json($reports->values());
            window.reportTrend = [];
            window.resolutionComparison = {};
            window.canSuggestResolution = @json(auth()->check());
            window.resolutionUrlTemplate = @json(url('/reports/__REPORT_ID__/resolution-claims/create'));
            window.loginUrl = @json(route('login'));
        </script>
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
            integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
        <script src="{{ asset('js/dashboard.js?v=20261119-all-map-zoom') }}" defer></script>
        <script>
            (() => {
                const logout = document.getElementById('map-logout-confirm');
                const openLogout = document.querySelector('[data-open-map-logout]');
                const closeLogout = document.querySelector('[data-close-map-logout]');
                openLogout?.addEventListener('click', () => logout?.showModal());
                closeLogout?.addEventListener('click', () => logout?.close());
                logout?.addEventListener('click', event => {
                    if (event.target === logout) logout.close();
                });
            })();
        </script>
        @include('partials.login-location-capture')
        <script src="{{ asset('js/theme.js?v=20261119-draggable-settings') }}" defer></script>
    </body>

</html>
