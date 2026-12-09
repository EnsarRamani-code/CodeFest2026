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
        <title>Community rewards shop · FixMyBlock</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link
            href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap"
            rel="stylesheet">
        <link rel="stylesheet" href="{{ asset('css/dashboard.css?v=20261119-report-before-after') }}">
    </head>

    <body class="account-page shop-page">
        <a class="skip-link" href="#main-content">Skip to main content</a>
        <header class="account-page-header">
            <a class="brand" href="{{ route('home') }}"><span class="brand-mark" aria-hidden="true">⌖</span><span
                    class="brand-name">fixmy<span>block</span></span></a>
            <nav aria-label="Account"><a href="{{ route('map') }}">Community</a><a
                    href="{{ route('my-reports') }}">My contributions</a><a
                    href="{{ route('account.settings') }}">Account settings</a></nav>
        </header>
        <main id="main-content" class="account-page-main">
            <a href="{{ route('my-reports') }}" class="back-link">← My contributions</a>
            <section class="shop-hero">
                <div>
                    <p class="eyebrow">COMMUNITY THANK-YOUS</p>
                    <h1>Small rewards.<br><em>Real neighborhood good.</em></h1>
                    <p>Your credits come from reports and fixes a moderator has verified.</p>
                </div>
                <div class="shop-balance"><span>YOUR
                        CREDITS</span><strong>{{ number_format(auth()->user()->credit_balance) }}</strong><small>150
                        credits = €1 shop value</small></div>
            </section>
            @if (session('success'))
                <div class="success-banner" role="status"><span aria-hidden="true">✓</span>{{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="form-alert" role="alert">{{ session('error') }}</div>
            @endif
            <div class="shop-value-note"><span aria-hidden="true">✦</span>
                <p><strong>Transparent value.</strong> Shop prices use the community rate of 150 credits per €1. Reward
                    requests are reviewed and fulfilled locally. Product stock and the final item are confirmed before
                    fulfilment; unavailable items can be declined and credits refunded.</p>
            </div>
            <section class="shop-catalog" aria-labelledby="catalog-title">
                <div class="account-section-heading">
                    <div>
                        <p class="eyebrow">THE REWARDS SHELF</p>
                        <h2 id="catalog-title">Choose a little thank-you</h2>
                    </div>
                </div>
                <div class="shop-item-grid">
                    @forelse($items as $item)
                        <article class="shop-item-card">
                            @if ($item->image_url)
                                <div class="shop-item-art shop-item-photo"><img src="{{ $item->image_url }}"
                                        alt="Product photo: {{ $item->name }}" loading="lazy" decoding="async"
                                        referrerpolicy="no-referrer"></div>
                            @else
                                <div class="shop-item-art" aria-hidden="true"><span>✦</span><i></i></div>
                            @endif
                            <span class="shop-item-value">€{{ number_format($item->price_credits / 150, 2) }}
                                value</span>
                            @if ($item->store_name && $item->product_url)
                                <div class="shop-product-source"><span>Product listing ·
                                        {{ $item->store_name }}</span><a href="{{ $item->product_url }}"
                                        target="_blank" rel="noopener noreferrer">View listing <span
                                            aria-hidden="true">↗</span></a></div>
                            @endif
                            <h3>{{ $item->name }}</h3>
                            <p>{{ $item->description }}</p>
                            <div class="shop-item-bottom">
                                <strong>{{ number_format($item->price_credits) }} <small>credits</small></strong>
                                <form method="POST" action="{{ route('shop.redeem', $item) }}">
                                    @csrf
                                    <button class="shop-request-button" type="submit"
                                        @disabled(auth()->user()->credit_balance < $item->price_credits)>Request reward <span
                                            aria-hidden="true">→</span></button>
                                </form>
                            </div>
                        </article>
                    @empty
                        <div class="empty-account-note">No rewards are available right now.</div>
                    @endforelse
                </div>
            </section>
            <section class="shop-history-grid">
                <article class="account-list-section">
                    <div class="account-section-heading">
                        <div>
                            <p class="eyebrow">YOUR REQUESTS</p>
                            <h2>Reward history</h2>
                        </div>
                    </div>
                    @if ($orders->isEmpty())
                        <div class="empty-account-note">You haven’t requested a reward yet.</div>
                    @else
                        <div class="shop-history-list">
                            @foreach ($orders as $order)
                                <div class="shop-history-row"><span class="shop-history-icon"
                                        aria-hidden="true">✦</span><span><strong>{{ $order->item->name }}</strong><small>{{ $order->created_at->format('M j, Y') }}
                                            · €{{ number_format($order->euro_value, 2) }} shop
                                            value</small></span><span
                                        class="order-status order-{{ $order->status }}">{{ ucfirst($order->status) }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </article>
                <article class="account-list-section">
                    <div class="account-section-heading">
                        <div>
                            <p class="eyebrow">CREDIT ACTIVITY</p>
                            <h2>Recent credits</h2>
                        </div>
                    </div>
                    @if ($transactions->isEmpty())
                        <div class="empty-account-note">Verified community contributions earn 10 credits each.</div>
                    @else
                        <div class="shop-history-list">
                            @foreach ($transactions as $transaction)
                                <div class="shop-history-row"><span
                                        class="transaction-sign {{ $transaction->amount > 0 ? 'positive' : 'negative' }}">{{ $transaction->amount > 0 ? '+' : '' }}{{ $transaction->amount }}</span><span><strong>{{ $transaction->description }}</strong><small>{{ $transaction->created_at->format('M j, Y') }}</small></span><span
                                        class="balance-after">{{ number_format($transaction->balance_after) }}
                                        bal.</span></div>
                            @endforeach
                        </div>
                    @endif
                </article>
            </section>
        </main>
        @include('partials.login-location-capture')
        <script src="{{ asset('js/theme.js?v=20261119-draggable-settings') }}" defer></script>
    </body>

</html>
