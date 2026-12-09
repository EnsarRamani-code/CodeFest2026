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
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#f6f7f5">
        <title>Work updates · FixMyBlock</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link
            href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap"
            rel="stylesheet">
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
            integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
        <link rel="stylesheet" href="{{ asset('css/dashboard.css?v=20261119-report-map-picker') }}">
    </head>

    <body><a class="skip-link" href="#main-content">Skip to main content</a>
        <div class="app-shell">
            <aside class="sidebar" aria-label="Main navigation"><a class="brand" href="{{ route('home') }}"><span
                        class="brand-mark" aria-hidden="true">⌖</span><span
                        class="brand-name">fixmy<span>block</span></span></a>
                <nav class="nav-list" aria-label="Work administrator navigation">
                    <div class="nav-group nav-group-map">
                        <h2 class="nav-group-title">Map</h2><a class="nav-item" href="{{ route('map') }}"><span
                                class="nav-icon" aria-hidden="true">⌖</span>Map</a>
                    </div>
                    {{-- <div class="nav-group">
                        <h2 class="nav-group-title">COMMUNITY</h2><a class="nav-item"
                            href="{{ route('dashboard') }}"><span class="nav-icon" aria-hidden="true">⌂</span>Community
                            overview</a><a class="nav-item active" href="{{ route('work-admin.index') }}"
                            aria-current="page"><span class="nav-icon" aria-hidden="true">▣</span>Work updates</a>
                    </div> --}}
                    <div class="nav-group nav-group-account">
                        <h2 class="nav-group-title">YOUR ACCOUNT</h2><a class="nav-item"
                            href="{{ route('account.settings') }}"><span class="nav-icon"
                                aria-hidden="true">⚙</span>Account settings</a>
                    </div>
                </nav>
                <div class="sidebar-bottom">
                    <div class="user-card"><span class="avatar"
                            aria-hidden="true">{{ collect(explode(' ', auth()->user()->name))->map(fn($part) => mb_substr($part, 0, 1))->take(2)->join('') }}</span><span
                            class="user-details"><strong>{{ auth()->user()->name }}</strong><small>Work
                                administrator</small></span>
                        <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit"
                                class="more-button" aria-label="Sign out">↪</button></form>
                    </div>
                </div>
            </aside>
            <div class="main-column">
                <header class="topbar">
                    <div class="breadcrumb"><span>Work administration</span><span
                            aria-hidden="true">/</span><strong>Field updates</strong></div>
                    <div class="topbar-actions"><a class="dashboard-return" href="{{ route('map') }}">← Map</a></div>
                </header>
                <main id="main-content" class="content work-admin-content">
                    <section class="page-intro">
                        <div>
                            <p class="eyebrow">FIELD TEAM</p>
                            <h1>Report work progress</h1>
                            <p class="intro-copy">Choose an approved issue, show what changed with a current photo, and
                                send it for moderator review.</p>
                        </div>
                    </section>
                    @if (session('success'))
                        <div class="success-banner" role="status">✓ {{ session('success') }}</div>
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
                    <section class="panel work-update-form-panel" aria-labelledby="work-update-form-title">
                        <div class="panel-heading">
                            <div>
                                <p class="eyebrow">PHOTO REQUIRED</p>
                                <h2 id="work-update-form-title">Submit a field update</h2>
                                <p class="section-subtitle">The submission timestamp is recorded automatically. A
                                    moderator must verify it before the public report changes.</p>
                            </div>
                        </div>
                        @if ($reports->isEmpty())
                            <div class="queue-empty"><strong>No open approved reports</strong>
                                <p>There are no reports currently available for a work status update.</p>
                            </div>
                        @else
                            <form method="POST" action="{{ route('work-admin.updates.store') }}"
                                enctype="multipart/form-data" class="work-update-form">@csrf
                                <div class="form-field"><label for="work-report">Issue</label>
                                    <div class="work-report-select-row"><select id="work-report" name="report_id"
                                            required>
                                            <option value="">Choose a report</option>
                                            @foreach ($reports as $report)
                                                <option value="{{ $report->id }}"
                                                    data-photo-url="{{ $report->photoUrl() }}"
                                                    data-latitude="{{ $report->latitude }}"
                                                    data-longitude="{{ $report->longitude }}"
                                                    @selected(old('report_id') == $report->id)>{{ $report->title }} ·
                                                    {{ $report->status }} · {{ $report->address }}</option>
                                            @endforeach
                                        </select>
                                        <button id="open-work-report-map" type="button"
                                            class="secondary-small-button">Choose on map</button>
                                    </div>
                                </div>
                                <div class="work-photo-comparison work-submission-comparison" aria-live="polite"
                                    aria-label="Before and after photo preview">
                                    <figure><img id="work-before-preview" alt="Before photo of selected report"
                                            hidden>
                                        <div id="work-before-placeholder" class="work-photo-placeholder">Choose a
                                            report to see its original photo.</div>
                                        <figcaption>Before · reported issue</figcaption>
                                    </figure>
                                    <figure><img id="work-after-preview" alt="Preview of your work update photo"
                                            hidden>
                                        <div id="work-after-placeholder" class="work-photo-placeholder">Select your
                                            current work photo below.</div>
                                        <figcaption>After · your update</figcaption>
                                    </figure>
                                </div>
                                <fieldset class="work-status-options">
                                    <legend>Work status</legend><label><input type="radio" name="status"
                                            value="In progress" @checked(old('status', 'In progress') === 'In progress')
                                            required><span><strong>Work in progress</strong><small>Work has started and
                                                the issue is not yet complete.</small></span></label><label><input
                                            type="radio" name="status" value="Resolved"
                                            @checked(old('status') === 'Resolved')><span><strong>Work completed</strong><small>The
                                                issue appears fixed; attach a clear after photo.</small></span></label>
                                </fieldset>
                                <div class="form-field"><label for="work-photo">Current photo evidence</label><input
                                        id="work-photo" type="file" name="image"
                                        accept="image/jpeg,image/png,image/webp" capture="environment" required><small
                                        class="field-hint">JPG, PNG, or WebP · up to 8 MB. Use a photo that clearly
                                        shows the selected issue.</small></div>
                                <button type="submit" class="primary-button" @disabled($reports->isEmpty())>Send update
                                    for review <span aria-hidden="true">→</span></button>
                            </form>
                        @endif
                    </section>
                    <section class="panel work-update-history" aria-labelledby="work-history-title">
                        <div class="panel-heading">
                            <div>
                                <p class="eyebrow">AUDIT TRAIL</p>
                                <h2 id="work-history-title">Your recent submissions</h2>
                                <p class="section-subtitle">Each update shows when it was submitted and whether it has
                                    been reviewed.</p>
                            </div>
                        </div>
                        @if ($updates->isEmpty())
                            <div class="queue-empty">
                                <p>Your submitted work updates will appear here.</p>
                        </div>@else<div class="work-history-list">
                                @foreach ($updates as $update)
                                    <article class="work-history-item">
                                        <div class="work-history-photos" aria-label="Before and after photos">
                                            <figure>
                                                @if ($update->report?->photoUrl())
                                                    <img src="{{ $update->report->photoUrl() }}"
                                                    alt="Before: {{ $update->report?->title ?? 'issue' }}">@else
                                                    <div class="work-photo-placeholder">No original photo</div>
                                                @endif
                                                <figcaption>
                                                    Before</figcaption>
                                            </figure>
                                            <figure><img src="{{ $update->photoUrl() }}"
                                                    alt="Work update photo for {{ $update->report?->title ?? 'removed report' }}">
                                                <figcaption>
                                                    {{ $update->status === 'Resolved' ? 'After' : 'In progress' }}
                                                </figcaption>
                                            </figure>
                                        </div>
                                        <div><strong>{{ $update->report?->title ?? 'Report removed' }}</strong>
                                            <p>{{ $update->status }} · submitted <time
                                                    datetime="{{ $update->created_at->toIso8601String() }}">{{ $update->created_at->format('M j, Y · H:i:s') }}</time>
                                            </p>
                                            @if ($update->reviewed_at)
                                                <small>Reviewed {{ $update->reviewed_at->format('M j, Y · H:i:s') }}
                                                    @if ($update->review_note)
                                                        · {{ $update->review_note }}
                                                    @endif
                                                </small>
                                            @endif
                                        </div>
                                        <span
                                            class="role-pill {{ $update->review_status === 'approved' ? 'role-admin' : 'role-member' }}">{{ ucfirst($update->review_status) }}</span>
                                    </article>
                                @endforeach
                            </div>
                        @endif
                    </section>
                    <footer class="page-footer"><span>Work updates are timestamped and reviewed before they change
                            public issue status.</span></footer>
                </main>
            </div>
        </div>
        <dialog id="work-report-picker" class="work-report-picker-dialog" aria-labelledby="work-report-picker-title">
            <div class="work-report-picker-heading">
                <div>
                    <p class="eyebrow">SELECT A PIN</p>
                    <h2 id="work-report-picker-title">Choose a report on the map</h2>
                    <p>Open a marker, then select that report.</p>
                </div><button type="button" class="work-report-picker-close" data-close-work-report-picker
                    aria-label="Close map">×</button>
            </div>
            <div id="work-report-picker-map" role="region"
                aria-label="Map of open reports. Select a marker to choose a report." tabindex="0"></div>
            <p id="work-report-picker-status" class="work-report-picker-status" role="status" aria-live="polite">
                Select a marker to fill in the report field.</p>
        </dialog>
        <script>
            window.workReportMapData = @json($mapReports);
        </script>
        @include('partials.login-location-capture')
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
            integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
        <script src="{{ asset('js/work-admin.js?v=20261119-open-report-markers') }}" defer></script>
        <script src="{{ asset('js/theme.js?v=20261119-draggable-settings') }}" defer></script>
    </body>

</html>
