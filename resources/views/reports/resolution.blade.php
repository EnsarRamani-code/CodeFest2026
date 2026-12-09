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
        <title>Suggest a verified fix · FixMyBlock</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link
            href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap"
            rel="stylesheet">
        <link rel="stylesheet" href="{{ asset('css/dashboard.css?v=20261119-report-before-after') }}">
    </head>

    <body class="report-form-page"><a class="skip-link" href="#report-main">Skip to resolution form</a>
        <header class="form-topbar"><a class="brand" href="{{ route('home') }}"><span class="brand-mark"
                    aria-hidden="true">⌖</span><span class="brand-name">fixmy<span>block</span></span></a>
            <div class="form-top-actions"><span>Earn <strong>10 credits</strong> if verified</span><a
                    href="{{ route('my-reports') }}">My contributions</a></div>
        </header>
        <main class="report-form-shell" id="report-main"><a href="{{ route('map') }}" class="back-link">← Back to
                community map</a>
            <div class="form-intro">
                <p class="eyebrow">CLOSE THE LOOP</p>
                <h1>Suggest this issue is resolved</h1>
                <p>A moderator will check your photo before updating the report and awarding credits.</p>
            </div>
            @if ($errors->any())
                <div class="form-alert" role="alert"><strong>We couldn’t submit this suggestion yet.</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="selected-report-card">
                @if ($report->image_path)
                    <img src="{{ $report->photoUrl() }}" alt="Original issue photo">
                @endif
                <div><span class="review-category">{{ $report->category }}</span>
                    <h2>{{ $report->title }}</h2>
                    <p>{{ $report->address }}</p><a
                        href="https://www.google.com/maps/search/?api=1&query={{ urlencode($report->latitude . ',' . $report->longitude) }}"
                        target="_blank" rel="noopener noreferrer">Open location in Google Maps ↗</a>
                </div>
            </div>
            <form class="report-form-card resolution-form" method="POST"
                action="{{ route('resolution.store', $report) }}" enctype="multipart/form-data">@csrf<div
                    class="form-section"><label for="description">What changed? <span
                            class="required">Required</span></label>
                    <textarea id="description" name="description" maxlength="1000" rows="4" required
                        placeholder="Briefly describe how the issue was fixed or what changed.">{{ old('description') }}</textarea><label for="photo" class="upload-drop" id="upload-drop"><span
                            class="upload-icon" aria-hidden="true">↑</span><strong id="upload-label">Add a photo of the
                            completed fix</strong><span>JPG, PNG, or WebP · up to 5 MB</span><input id="photo"
                            name="photo" type="file" accept="image/jpeg,image/png,image/webp" capture="environment"
                            required><span class="field-meta">Please avoid faces, license plates, and personal
                            details.</span></label><img id="photo-preview" class="photo-preview"
                        alt="Preview of the resolution evidence photo" hidden>
                </div>
                <div class="form-submit-row"><a href="{{ route('map') }}" class="cancel-link">Cancel</a><button
                        type="submit" class="primary-button submit-report-button">Send for review <span
                            aria-hidden="true">→</span></button></div>
            </form>
            <p class="privacy-note">Your suggestion stays private until a moderator reviews it. Verified fixes earn 10
                credits.</p>
        </main>
        <script src="{{ asset('js/dashboard.js?v=20261119-all-map-zoom') }}" defer></script>
        @include('partials.login-location-capture')
        <script src="{{ asset('js/theme.js?v=20261119-draggable-settings') }}" defer></script>
    </body>

</html>
