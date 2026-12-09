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
        <meta name="theme-color" content="#f6f7f5">
        <title>Database · FixMyBlock</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link
            href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap"
            rel="stylesheet">
        <link rel="stylesheet" href="{{ asset('css/dashboard.css?v=20261119-admin-change-review') }}">
    </head>

    <body>
        <a class="skip-link" href="#database-main">Skip to database records</a>
        <div class="app-shell">
            <aside class="sidebar" aria-label="Main navigation">
                <a class="brand" href="{{ route('home') }}"><span class="brand-mark" aria-hidden="true">⌖</span><span
                        class="brand-name">fixmy<span>block</span></span></a>
                <nav class="nav-list" id="dashboard-nav" aria-label="Administration navigation">
                    <div class="nav-group nav-group-map">
                        <h2 class="nav-group-title">Map</h2><a class="nav-item" href="{{ route('map') }}"><span
                                class="nav-icon" aria-hidden="true">⌖</span>Map</a>
                    </div>
                    <div class="nav-group">
                        <h2 class="nav-group-title">EXPLORE</h2><a class="nav-item"
                            href="{{ route('dashboard') }}"><span class="nav-icon" aria-hidden="true">⌂</span>Community
                            overview</a>
                    </div>
                    <div class="nav-group nav-group-admin">
                        <h2 class="nav-group-title">ADMINISTRATION</h2><a class="nav-item"
                            href="{{ route('admin.dashboard') }}"><span class="nav-icon"
                                aria-hidden="true">⌂</span>Admin dashboard</a><a class="nav-item"
                            href="{{ route('admin.dashboard') }}#people-queue"><span class="nav-icon"
                                aria-hidden="true">♙</span>Account management</a>
                        @if (auth()->user()->hasAdminAccess())
                            <a class="nav-item" href="{{ route('admin.support-requests') }}"><span class="nav-icon"
                                    aria-hidden="true">♧</span>Support review</a>
                        @endif
                    </div>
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
                    <div class="breadcrumb"><a href="{{ route('admin.dashboard') }}">Administration</a><span
                            aria-hidden="true">/</span><strong>Database</strong></div>
                    <div class="topbar-actions"><a class="dashboard-return" href="{{ route('admin.dashboard') }}">←
                            Back to admin dashboard</a></div>
                </header>
                <main id="database-main" class="content admin-content database-content">
                    <section class="page-intro">
                        <div>
                            <p class="eyebrow">DATA EXPLORER</p>
                            <h1>Application database</h1>
                            <p class="intro-copy">Browse stored records by table and search records against linked
                                account details.</p>
                        </div>
                    </section>
                    @if (session('success'))
                        <div class="success-banner" role="status"><span
                                aria-hidden="true">✓</span>{{ session('success') }}</div>
                    @endif
                    <div class="database-layout">
                        <section class="database-table-panel" aria-labelledby="database-table-title">
                            <div class="database-table-selector" aria-label="Choose a database table">
                                <p class="eyebrow">TABLES</p>
                                <nav class="database-table-nav">
                                    @foreach ($tables as $key => $info)
                                        <a href="{{ route('admin.database', ['table' => $key]) }}"
                                            @if ($selectedTable === $key) aria-current="page" class="active" @endif>{{ $info['label'] }}</a>
                                    @endforeach
                                </nav>
                                <p class="database-privacy-note">Credential values, reset tokens, job payloads, and
                                    token secrets are hidden from this view.</p>
                            </div>
                            <div class="database-table-heading">
                                <div>
                                    <p class="eyebrow">{{ $selectedTable }}</p>
                                    <h2 id="database-table-title">{{ $definition['label'] }}</h2>
                                    <p>{{ $rows->total() }} record{{ $rows->total() === 1 ? '' : 's' }} · newest
                                        records first</p>
                                </div>
                            </div>
                            <form method="GET" action="{{ route('admin.database') }}" class="database-search-form">
                                <input type="hidden" name="table" value="{{ $selectedTable }}">
                                <label class="sr-only" for="database-search-primary">Search this table</label><input
                                    id="database-search-primary" name="q" type="search"
                                    value="{{ $term }}" maxlength="120"
                                    placeholder="Search {{ strtolower($definition['label']) }}…">
                                <label class="sr-only" for="database-search-linked-user">Filter by the linked user or
                                    activity actor</label><input id="database-search-linked-user" name="user_q"
                                    type="search" value="{{ $userTerm }}" maxlength="120"
                                    placeholder="User name, email, or account ID…">
                                <button type="submit" class="primary-button">Search</button>
                            </form>
                            <p class="database-search-hint">The second field resolves an account by name, email, or ID.
                                In Activity log, results are filtered by that account’s actor ID.</p>
                            <div class="database-record-count" aria-live="polite">Showing
                                {{ $rows->firstItem() ?? 0 }}–{{ $rows->lastItem() ?? 0 }} of {{ $rows->total() }}
                                matching records</div>
                            <div class="database-records-scroll" tabindex="0" role="region"
                                aria-label="{{ $definition['label'] }} records">
                                <table class="database-records-table">
                                    <thead>
                                        <tr>
                                            @foreach ($definition['columns'] as $column)
                                                <th scope="col">{{ str_replace('_', ' ', ucfirst($column)) }}</th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($rows as $row)
                                            <tr>
                                                @foreach ($definition['columns'] as $column)
                                                    <td>{{ $row->{$column} ?? '—' }}</td>
                                                @endforeach
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="{{ count($definition['columns']) }}"
                                                    class="empty-table">No records match these searches.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            <nav class="database-pagination" aria-label="Database records pages">
                                @if ($rows->onFirstPage())
                                <span aria-disabled="true">← Previous</span>@else<a
                                        href="{{ $rows->previousPageUrl() }}">← Previous</a>
                                @endif
                                <span>Page {{ $rows->currentPage() }} of {{ max(1, $rows->lastPage()) }}</span>
                                @if ($rows->hasMorePages())
                                <a href="{{ $rows->nextPageUrl() }}">Next →</a>@else<span
                                        aria-disabled="true">Next →</span>
                                @endif
                            </nav>
                        </section>
                    </div>
                </main>
            </div>
        </div>
        @include('partials.login-location-capture')
        <script src="{{ asset('js/theme.js?v=20261119-draggable-settings') }}" defer></script>
    </body>

</html>
