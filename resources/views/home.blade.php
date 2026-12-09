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
        <meta name="theme-color" content="#fbf8f1">
        <meta name="description"
            content="See a neighborhood issue, report it with a photo, and help make your community better with FixMyBlock.">
        <title>FixMyBlock · Good things happen when neighbors care</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link
            href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap"
            rel="stylesheet">
        <link rel="stylesheet" href="{{ asset('css/dashboard.css?v=20261119-home-navbar-full-width') }}">
    </head>

    <body class="landing-page"><a class="skip-link" href="#landing-main">Skip to main content</a>
        <header class="landing-header"><a class="brand" href="{{ route('home') }}" aria-label="FixMyBlock home"><span
                    class="brand-mark" aria-hidden="true"><svg viewBox="0 0 32 32" fill="none">
                        <path
                            d="M16 3.5c-6.35 0-11.5 4.98-11.5 11.12C4.5 23.04 16 29 16 29s11.5-5.96 11.5-14.38C27.5 8.48 22.35 3.5 16 3.5Z"
                            fill="currentColor" />
                        <path d="M16 9v12m-6-6h12" stroke="#fff" stroke-width="2.5" stroke-linecap="round" />
                    </svg></span><span class="brand-name">fixmy<span>block</span></span></a>
            <nav class="landing-nav" aria-label="Main navigation"><a href="#how-it-works">How it works</a><a
                    href="#rewards">Community rewards</a><a href="{{ route('map') }}">Explore reports</a></nav>
            <div class="landing-account">@auth<a class="landing-login" href="{{ route('my-reports') }}">My reports</a><a
                        class="landing-nav-cta" href="{{ route('map') }}">Go to community <span
                        aria-hidden="true">→</span></a>@else<a class="landing-login" href="{{ route('login') }}">Sign
                        in</a><a class="landing-nav-cta" href="{{ route('register') }}">Join your neighbors <span
                        aria-hidden="true">→</span></a>@endauth
            </div>
            <button class="landing-menu-toggle" type="button" aria-label="Open navigation"
                aria-expanded="false">☰</button>
        </header>
        <main id="landing-main">
            <section class="hero-section">
                <div class="hero-copy">
                    <div class="hero-kicker"><span class="hero-kicker-spark" aria-hidden="true">✳</span> A LITTLE CARE
                        GOES A LONG WAY</div>
                    <h1>Good things<br>happen when<br><em>neighbors care.</em></h1>
                    <p class="hero-description">Spot something that needs attention? Share it with your neighborhood.
                        Together, we can turn small local fixes into a place everyone feels good calling home.</p>
                    <div class="hero-actions">@auth<a class="hero-primary" href="{{ route('reports.create') }}">Report a
                            problem <span aria-hidden="true">↗</span></a>@else<a class="hero-primary"
                                href="{{ route('register') }}">Join & report an issue <span
                                aria-hidden="true">↗</span></a>@endauth
                        <a class="hero-secondary" href="{{ route('map') }}">
                            See your neighborhood <span aria-hidden="true">↓</span></a>
                    </div>
                    <div class="hero-trust">
                        <div class="avatar-stack" aria-hidden="true">
                            <span>MK</span><span>AP</span><span>JN</span><b>+</b>
                        </div><span><strong>Neighbors make the
                                difference.</strong><br>Every report brings a better block closer.</span>
                    </div>
                </div>
                <div class="hero-art" aria-label="Illustration of neighbors improving their neighborhood">
                    <div class="art-orbit orbit-one"></div>
                    <div class="art-orbit orbit-two"></div>
                    <div class="art-sun"></div>
                    <a class="hero-map-link" href="{{ route('map') }}"
                        aria-label="Open the interactive community map">
                        <div class="map-art-card">
                            <div class="map-art-top"><span><i></i> YOUR NEIGHBORHOOD</span><span
                                    class="map-art-controls">＋
                                    &nbsp;−</span></div><svg class="neighborhood-art" viewBox="0 0 620 440"
                                role="img" aria-labelledby="art-title art-desc">
                                <title id="art-title">A neighborhood map with community reports</title>
                                <desc id="art-desc">A playful illustrated map with trees, homes, roads, a park, and
                                    three
                                    issue location markers.</desc>
                                <rect width="620" height="440" fill="#edf1e7" />
                                <path d="M-30 318 198 157 290 220 440 58 676 210v254H-30Z" fill="#d8e6d3" />
                                <path d="M-50 90 160 248l110-70 132 143 245-182" fill="none" stroke="#fffdf8"
                                    stroke-width="45" stroke-linecap="round" />
                                <path
                                    d="M117-30 181 160l-43 176 83 140M349-30l-42 128 91 130 13 244M-30 374l165-77 211 27 307-104"
                                    fill="none" stroke="#fffdf8" stroke-width="28" stroke-linecap="round" />
                                <path d="M-50 90 160 248l110-70 132 143 245-182" fill="none" stroke="#d5cbb8"
                                    stroke-width="2" stroke-dasharray="8 10" />
                                <path d="M-30 318 198 157 290 220 440 58 676 210" fill="none" stroke="#b8d3b3"
                                    stroke-width="3" />
                                <g fill="#f4d7bd" stroke="#fffaf2" stroke-width="6">
                                    <path d="m64 107 54-31 48 31v51H64z" />
                                    <path d="m430 97 55-36 53 36v56h-108z" />
                                    <path d="m385 331 49-30 55 31v51H385z" />
                                    <path d="m209 65 44-27 43 28v48h-87z" />
                                </g>
                                <g fill="#b2ccab">
                                    <circle cx="85" cy="286" r="24" />
                                    <circle cx="94" cy="273" r="16" />
                                    <circle cx="535" cy="286" r="27" />
                                    <circle cx="550" cy="270" r="17" />
                                    <circle cx="257" cy="346" r="20" />
                                    <circle cx="260" cy="334" r="14" />
                                </g>
                                <g transform="translate(270 161)">
                                    <circle r="35" fill="#fff" opacity=".55" />
                                    <circle r="25" fill="#247250" />
                                    <path d="M0-11v22M-11 0h22" stroke="#fff" stroke-width="5"
                                        stroke-linecap="round" />
                                    <circle r="4" fill="#fff" />
                                </g>
                                <g transform="translate(457 248)">
                                    <circle r="27" fill="#fff" opacity=".7" />
                                    <path d="M0-23c-11 0-20 8-20 19 0 14 20 28 20 28S20 10 20-4C20-15 11-23 0-23Z"
                                        fill="#d88d3d" />
                                    <circle cy="-5" r="5" fill="#fff" />
                                </g>
                                <g transform="translate(172 351)">
                                    <circle r="27" fill="#fff" opacity=".7" />
                                    <path d="M0-23c-11 0-20 8-20 19 0 14 20 28 20 28S20 10 20-4C20-15 11-23 0-23Z"
                                        fill="#527ca6" />
                                    <circle cy="-5" r="5" fill="#fff" />
                                </g>
                            </svg>
                            <div class="map-art-caption"><span class="caption-pin"
                                    aria-hidden="true">⌖</span><span><strong>A better block starts
                                        here</strong><small>Your
                                        neighbors are already making a difference</small></span><span
                                    class="caption-arrow" aria-hidden="true">↗</span></div>
                        </div>
                    </a>
                    <div class="float-note float-note-one"><span class="float-icon float-icon-green"
                            aria-hidden="true">✓</span><span><strong>{{ $resolvedCount }} issues
                                resolved</strong><small>Because neighbors spoke up</small></span></div>
                    <div class="float-note float-note-two"><span class="float-icon float-icon-gold"
                            aria-hidden="true">✦</span><span><strong>Earn community credits</strong><small>Thank-you
                                rewards for real impact</small></span></div><span class="art-doodle doodle-one"
                        aria-hidden="true">✳</span><span class="art-doodle doodle-two" aria-hidden="true">✦</span>
                </div>
            </section>
            <div class="landing-marquee" aria-label="Community principles"><span>NOTICE IT</span><i>✳</i><span>REPORT
                    IT</span><i>✳</i><span>MAKE IT BETTER</span><i>✳</i><span>GIVE BACK</span><i>✳</i><span>NOTICE
                    IT</span><i>✳</i></div>
            <section class="landing-proof" aria-label="Community impact">
                <div><strong>{{ number_format($reportCount) }}</strong><span>verified reports shared</span></div>
                <div><strong>{{ number_format($resolvedCount) }}</strong><span>neighborhood fixes celebrated</span>
                </div>
                <div><strong>{{ number_format($creditsAwarded) }}</strong><span>credits given back to neighbors</span>
                </div>
                <div class="proof-note"><span class="live-dot"></span>Real reports. Reviewed by your community.</div>
            </section>
            <section class="how-section" id="how-it-works">
                <div class="section-heading">
                    <p class="eyebrow">FROM NOTICE TO NEIGHBORHOOD CHANGE</p>
                    <h2>Three small steps.<br><em>A better place to live.</em></h2>
                    <p>FixMyBlock makes it easy to turn your “someone should do something” into a simple, helpful next
                        step.</p>
                </div>
                <div class="steps-grid">
                    <article class="step-card step-peach">
                        <div class="step-top"><span class="step-index">01</span><span class="step-icon"
                                aria-hidden="true">⌖</span></div>
                        <h3>Spot it</h3>
                        <p>See a broken light, a blocked curb ramp, or something else that needs attention? Pin the
                            place on the map.</p><span class="step-decoration decoration-sun"
                            aria-hidden="true">✳</span>
                    </article>
                    <article class="step-card step-green">
                        <div class="step-top"><span class="step-index">02</span><span class="step-icon"
                                aria-hidden="true">▧</span></div>
                        <h3>Share it</h3>
                        <p>Add a photo and a few helpful details. A community moderator checks each report before it
                            goes public.</p><span class="step-decoration decoration-leaf" aria-hidden="true">✿</span>
                    </article>
                    <article class="step-card step-blue">
                        <div class="step-top"><span class="step-index">03</span><span class="step-icon"
                                aria-hidden="true">↗</span></div>
                        <h3>Help fix it</h3>
                        <p>Follow progress, suggest when a repair is complete, and earn credits when your real-world
                            reports are verified.</p><span class="step-decoration decoration-star"
                            aria-hidden="true">✦</span>
                    </article>
                </div>
            </section>
            <section class="rewards-section" id="rewards">
                <div class="rewards-shape rewards-shape-one"></div>
                <div class="rewards-copy">
                    <p class="eyebrow">A LITTLE THANK-YOU FOR REAL IMPACT</p>
                    <h2>Good neighbors<br>deserve <em>good things.</em></h2>
                    <p>When a moderator confirms your genuine report—or verifies your photo of a completed fix—you earn
                        <strong>10 credits</strong>. Save them for small community rewards in the shop.
                    </p><a class="reward-link"
                        href="{{ auth()->check() ? route('shop.index') : route('register') }}">{{ auth()->check() ? 'Explore the rewards shop' : 'Join and start earning' }}
                        <span aria-hidden="true">→</span></a>
                </div>
                <div class="reward-ticket"><span class="ticket-kicker">THE NEIGHBOR RATE</span>
                    <div class="ticket-equation"><strong>150</strong><span
                            class="ticket-equals">=</span><strong>€1</strong></div>
                    <p>credits</p>
                    <div class="ticket-rule"></div><span class="ticket-note">A small, transparent value.<br>Earned
                        only when a neighbor verifies your contribution.</span><span class="ticket-seal"
                        aria-hidden="true">✦</span>
                </div>
            </section>
            <section class="landing-cta">
                <div class="cta-shape cta-shape-left" aria-hidden="true"></div>
                <div class="cta-shape cta-shape-right" aria-hidden="true"></div>
                <p class="eyebrow">THE BEST BLOCKS ARE BUILT TOGETHER</p>
                <h2>See something?<br><em>Say something.</em></h2>
                <p>One good report can make a corner safer for everyone.</p>@auth<a class="hero-primary"
                        href="{{ route('reports.create') }}">Report a neighborhood issue <span
                        aria-hidden="true">↗</span></a>@else<a class="hero-primary"
                        href="{{ route('register') }}">Join your neighborhood <span
                        aria-hidden="true">↗</span></a>@endauth
            </section>
        </main>
        <footer class="landing-footer"><a class="brand" href="{{ route('home') }}"><span class="brand-mark"
                    aria-hidden="true">⌖</span><span class="brand-name">fixmy<span>block</span></span></a><span>Small
                fixes. Stronger neighborhoods.</span>
            <div><a href="{{ route('map') }}">Explore reports</a><a href="{{ route('login') }}">Sign in</a>
            </div>
        </footer>
        <script>
            document.querySelector('.landing-menu-toggle')?.addEventListener('click', e => {
                const nav = document.querySelector('.landing-nav');
                const open = e.currentTarget.getAttribute('aria-expanded') === 'true';
                e.currentTarget.setAttribute('aria-expanded', String(!open));
                e.currentTarget.setAttribute('aria-label', open ? 'Open navigation' : 'Close navigation');
                nav.classList.toggle('nav-open', !open);
            });
        </script>
        @include('partials.login-location-capture')
        <script src="{{ asset('js/theme.js?v=20261119-draggable-settings') }}" defer></script>
    </body>

</html>
