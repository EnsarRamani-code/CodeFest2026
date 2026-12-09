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
        <title>My contributions · FixMyBlock</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link
            href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap"
            rel="stylesheet">
        <link rel="stylesheet" href="{{ asset('css/dashboard.css?v=20261119-report-before-after') }}">
    </head>

    <body class="account-page"><a class="skip-link" href="#main-content">Skip to main content</a>
        <header class="account-page-header"><a class="brand" href="{{ route('home') }}"><span class="brand-mark"
                    aria-hidden="true">⌖</span><span class="brand-name">fixmy<span>block</span></span></a>
            <nav aria-label="Account"><a href="{{ route('map') }}">Community</a><a
                    href="{{ route('shop.index') }}" class="account-header-credit">✦
                    {{ number_format(auth()->user()->credit_balance) }} credits · Shop</a></nav>
        </header>
        <main id="main-content" class="account-page-main"><a href="{{ route('map') }}" class="back-link">←
                Community</a>
            <section class="account-welcome">
                <div>
                    <p class="eyebrow">YOUR NEIGHBORHOOD CONTRIBUTIONS</p>
                    <h1>My contributions</h1>
                    <p>Follow your reports and any fix suggestions you’ve shared.</p>
                </div>
                <div class="balance-card"><span>YOUR
                        BALANCE</span><strong>{{ number_format(auth()->user()->credit_balance) }}
                        <small>credits</small></strong><a href="{{ route('shop.index') }}">Browse rewards →</a></div>
            </section>
            @if (session('success'))
                <div class="success-banner" role="status"><span aria-hidden="true">✓</span>{{ session('success') }}
                </div>
            @endif
            <section class="account-list-section" aria-labelledby="my-reports-title">
                <div class="account-section-heading">
                    <div>
                        <p class="eyebrow">ISSUES YOU REPORTED</p>
                        <h2 id="my-reports-title">My issue reports <span
                                class="heading-count">{{ $reports->count() }}</span></h2>
                    </div><a class="secondary-small-button" href="{{ route('reports.create') }}">＋ New report</a>
                </div>
                @if ($reports->isEmpty())
                    <div class="queue-empty"><span aria-hidden="true">⌖</span><strong>No reports yet</strong>
                        <p>Spot an issue? Add a photo and send your first report to the moderator queue.</p><a
                            href="{{ route('reports.create') }}" class="hero-primary">Report an issue →</a>
                </div>@else<div class="contribution-list">
                        @foreach ($reports as $report)
                            <article class="contribution-card">
                                @if ($report->image_path)
                                    <img src="{{ $report->photoUrl() }}" alt="Your photo for {{ $report->title }}"
                                    class="contribution-photo">@else<div
                                        class="contribution-photo placeholder-photo" aria-hidden="true">⌖</div>
                                @endif
                                <div class="contribution-copy">
                                    <div class="contribution-title-row">
                                        <div><span
                                                class="review-pill review-{{ $report->review_status }}">{{ ucfirst($report->review_status) }}{{ $report->review_status === 'pending' ? ' review' : '' }}</span>
                                            <h3>{{ $report->title }}</h3>
                                        </div>
                                        @if ($report->review_status === 'approved')
                                            <span
                                                class="status-pill {{ $report->status === 'Resolved' ? 'status-resolved' : ($report->status === 'In progress' ? 'status-progress' : 'status-reported') }}"><span
                                                    aria-hidden="true"></span>{{ $report->status }}</span>
                                        @endif
                                    </div>
                                    <p>{{ $report->description }}</p><small>{{ $report->category }} ·
                                        {{ $report->address }} · Sent
                                        {{ $report->created_at->diffForHumans() }}</small>
                                    @if ($report->moderation_note)
                                        <div class="moderation-feedback"><strong>Moderator
                                                note</strong><span>{{ $report->moderation_note }}</span></div>
                                    @endif
                                </div>
                                <div class="contribution-reward">
                                    @if ($report->review_status === 'approved' && $report->reviewed_by)
                                        <span class="credit-earned">+10 credits</span>
                                    @elseif($report->review_status === 'pending')
                                    <span>Awaiting review</span>@else<span>Not eligible</span>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>
            <section class="account-list-section" aria-labelledby="my-claims-title">
                <div class="account-section-heading">
                    <div>
                        <p class="eyebrow">FIXES YOU SPOTTED</p>
                        <h2 id="my-claims-title">Resolution suggestions <span
                                class="heading-count">{{ $claims->count() }}</span></h2>
                    </div>
                </div>
                @if ($claims->isEmpty())
                    <div class="empty-account-note">When you see a reported issue has been fixed, open it from the map
                    and send a photo so a moderator can verify the resolution.</div>@else<div
                        class="claim-history-list">
                        @foreach ($claims as $claim)
                            <article class="claim-history-card"><img src="{{ asset('storage/' . $claim->photo_path) }}"
                                    alt="Your resolution photo for {{ $claim->report->title }}">
                                <div><span
                                        class="review-pill review-{{ $claim->status }}">{{ ucfirst($claim->status) }}</span>
                                    <h3>{{ $claim->report->title }}</h3>
                                    <p>{{ $claim->description }}</p>
                                    @if ($claim->moderation_note)
                                        <small class="moderation-feedback-text">Moderator note:
                                            {{ $claim->moderation_note }}</small>
                                    @endif
                                </div>
                                <span
                                    class="credit-earned">{{ $claim->status === 'approved' ? '+10 credits' : ($claim->status === 'pending' ? 'Under review' : '—') }}</span>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>
        </main>
        @include('partials.login-location-capture')
        <script src="{{ asset('js/theme.js?v=20261119-draggable-settings') }}" defer></script>
    </body>

</html>
