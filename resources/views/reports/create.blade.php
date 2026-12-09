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
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="#f6f7f5">
        <title>Report an issue · FixMyBlock</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link
            href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap"
            rel="stylesheet">
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
            integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
        <link rel="stylesheet" href="{{ asset('css/dashboard.css?v=20261119-report-before-after') }}">
    </head>

    <body class="report-form-page"><a class="skip-link" href="#report-main">Skip to report form</a>
        <header class="form-topbar"><a class="brand" href="{{ route('map') }}"><span class="brand-mark"
                    aria-hidden="true">⌖</span><span class="brand-name">fixmy<span>block</span></span></a>
            <div class="form-top-actions"><span>Signed in as <strong>{{ auth()->user()->name }}</strong></span><a
                    href="{{ route('map') }}">Map</a></div>
        </header>
        <main class="report-form-shell" id="report-main"><a href="{{ route('map') }}" class="back-link">← Back to
                community</a>
            <div class="form-intro">
                <p class="eyebrow">HELP YOUR NEIGHBORS</p>
                <h1>Report a neighborhood issue</h1>
                <p>Share a clear photo and location. A moderator checks each report before it appears on the public map.
                </p>
            </div>
            @if ($errors->any())
                <div class="form-alert" role="alert"><strong>We couldn’t submit this report yet.</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form class="report-form-card" method="POST" action="{{ route('reports.store') }}"
                enctype="multipart/form-data">
                @csrf
                <div class="form-section">
                    <div class="form-section-heading"><span class="step-number">1</span>
                        <div>
                            <h2>What happened?</h2>
                            <p>Give your report a helpful title and a little detail.</p>
                        </div>
                    </div><label for="title">Report title <span class="required">Required</span></label><input
                        id="title" name="title" type="text" value="{{ old('title') }}" maxlength="120"
                        placeholder="For example, ‘Streetlight is out’" required><label
                        for="category">Category</label><select id="category" name="category" required>
                        <option value="">Choose a category</option>
                        @foreach (['Accessibility', 'Parks & trees', 'Public spaces', 'Roads & paths', 'Street lighting', 'Traffic safety', 'Waste & recycling', 'Water & drainage'] as $category)
                            <option value="{{ $category }}" @selected(old('category') === $category)>{{ $category }}
                            </option>
                        @endforeach
                    </select><label for="description">Description</label>
                    <textarea id="description" name="description" maxlength="2000" rows="4"
                        placeholder="What should your neighbors know? Mention anything that could help someone locate or understand the issue."
                        required>{{ old('description') }}</textarea>
                    <div class="field-meta">Keep personal information out of your report.</div>
                </div>
                <div class="form-section">
                    <div class="form-section-heading"><span class="step-number">2</span>
                        <div>
                            <h2>Add a photo <span class="required">Required</span></h2>
                            <p>A clear photo helps the community understand what needs attention.</p>
                        </div>
                    </div><label for="photo" class="upload-drop" id="upload-drop"><span class="upload-icon"
                            aria-hidden="true">↑</span><strong id="upload-label">Choose a photo or take one
                            now</strong><span>JPG, PNG, or WebP · up to 5 MB</span><input id="photo" name="photo"
                            type="file" accept="image/jpeg,image/png,image/webp" capture="environment" required
                            aria-describedby="photo-help"></label><span id="photo-help" class="field-meta">Please avoid
                        including faces, license plates, or other identifying details.</span><img id="photo-preview"
                        class="photo-preview" alt="Preview of the photo you selected" hidden>
                </div>
                <div class="form-section">
                    <div class="form-section-heading"><span class="step-number">3</span>
                        <div>
                            <h2>Where is it?</h2>
                            <p>Enter a nearby address, then select the exact spot on the map.</p>
                        </div>
                    </div><label for="address">Nearby address or landmark</label><input id="address" name="address"
                        type="text" value="{{ old('address') }}" maxlength="180"
                        placeholder="Street, crossing, or nearby landmark" autocomplete="street-address" required>
                    <div class="map-instructions" id="location-help">Select the issue location on the map, use your
                        device location, or enter coordinates below.</div><button type="button" class="locate-button"
                        id="locate-me">◎ Use my current location</button>
                    <div id="report-location-map" class="report-location-map" role="application"
                        aria-label="Location picker map. Use the arrow keys to move the map, or activate the map to select a report location."
                        tabindex="0"></div>
                    <div class="coordinate-inputs">
                        <div><label for="latitude">Latitude</label><input type="number" id="latitude"
                                name="latitude" value="{{ old('latitude') }}" min="-90" max="90"
                                step="any" inputmode="decimal" required></div>
                        <div><label for="longitude">Longitude</label><input type="number" id="longitude"
                                name="longitude" value="{{ old('longitude') }}" min="-180" max="180"
                                step="any" inputmode="decimal" required></div>
                    </div>
                    <p id="selected-location" class="selected-location" aria-live="polite">No map location selected
                        yet.</p>
                </div>
                <div class="form-submit-row"><a href="{{ route('map') }}"
                        class="cancel-link">Cancel</a><button type="submit"
                        class="primary-button submit-report-button">Send for review <span
                            aria-hidden="true">→</span></button></div>
            </form>
            <p class="privacy-note">Your name appears with the report so neighbors can follow up. Your email stays
                private.</p>
        </main>
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
            integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
        <script src="{{ asset('js/dashboard.js?v=20261119-all-map-zoom') }}" defer></script>
        @include('partials.login-location-capture')
        <script src="{{ asset('js/theme.js?v=20261119-draggable-settings') }}" defer></script>
    </body>

</html>
