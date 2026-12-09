document.addEventListener("DOMContentLoaded", () => {
    const reducedMotion = window.matchMedia(
        "(prefers-reduced-motion: reduce)",
    ).matches;
    const escapeHtml = (value) =>
        String(value ?? "").replace(
            /[&<>"']/g,
            (char) =>
                ({
                    "&": "&amp;",
                    "<": "&lt;",
                    ">": "&gt;",
                    '"': "&quot;",
                    "'": "&#039;",
                })[char],
        );

    // Draw the 7-day status trend as native SVG so it stays crisp, lightweight and screen-reader labelled.
    const chart = document.getElementById("trend-chart");
    const trend = window.reportTrend || [];
    if (chart && trend.length) {
        const width = 640,
            height = 205,
            pad = { left: 38, right: 14, top: 15, bottom: 29 };
        const innerWidth = width - pad.left - pad.right,
            innerHeight = height - pad.top - pad.bottom;
        const maxValue = Math.max(
            1,
            ...trend.flatMap((point) => [
                point.reported,
                point.progress,
                point.resolved,
            ]),
        );
        const x = (index) =>
            pad.left +
            (trend.length < 2
                ? innerWidth / 2
                : (index * innerWidth) / (trend.length - 1));
        const y = (value) =>
            pad.top + innerHeight - (value / maxValue) * innerHeight;
        const ns = "http://www.w3.org/2000/svg";
        const add = (tag, attrs, parent = chart) => {
            const node = document.createElementNS(ns, tag);
            Object.entries(attrs).forEach(([key, value]) =>
                node.setAttribute(key, value),
            );
            parent.appendChild(node);
            return node;
        };
        for (let step = 0; step <= 3; step += 1) {
            const value = Math.round((maxValue * step) / 3),
                yy = y(value);
            add("line", {
                x1: pad.left,
                x2: width - pad.right,
                y1: yy,
                y2: yy,
                class: "chart-gridline",
            });
            const label = add("text", {
                x: pad.left - 9,
                y: yy + 3,
                "text-anchor": "end",
                class: "chart-axis-label",
            });
            label.textContent = String(value);
        }
        trend.forEach((point, index) => {
            const label = add("text", {
                x: x(index),
                y: height - 7,
                "text-anchor": "middle",
                class: "chart-axis-label",
            });
            label.textContent = point.label;
        });
        const series = [
            { key: "reported", color: "#d58a35", label: "Needs attention" },
            { key: "progress", color: "#5686b3", label: "In progress" },
            { key: "resolved", color: "#45a076", label: "Resolved" },
        ];
        series.forEach((item) => {
            const points = trend.map(
                (point, index) => `${x(index)},${y(point[item.key])}`,
            );
            add("polyline", {
                points: points.join(" "),
                fill: "none",
                stroke: item.color,
                "stroke-width": "3",
                "stroke-linecap": "round",
                "stroke-linejoin": "round",
                class: "chart-series",
            });
            trend.forEach((point, index) => {
                const circle = add("circle", {
                    cx: x(index),
                    cy: y(point[item.key]),
                    r: "4",
                    fill: item.color,
                    class: "chart-point",
                });
                const title = add("title", {}, circle);
                title.textContent = `${point.date}: ${point[item.key]} ${item.label.toLowerCase()}`;
            });
        });
    }

    const analytics = document.querySelector(".analytics-grid");
    if (analytics) {
        if (!reducedMotion && "IntersectionObserver" in window) {
            const observer = new IntersectionObserver(
                (entries) =>
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            analytics.classList.add("is-visible");
                            observer.disconnect();
                        }
                    }),
                { threshold: 0.12 },
            );
            observer.observe(analytics);
        } else analytics.classList.add("is-visible");
        window.setTimeout(
            () =>
                document
                    .querySelectorAll(".donut[data-percentage]")
                    .forEach((donut) => {
                        donut.style.setProperty(
                            "--percentage",
                            `${Math.max(0, Math.min(100, Number(donut.dataset.percentage)))}%`,
                        );
                    }),
            reducedMotion ? 0 : 120,
        );
    }

    // Photo preview and a keyboard-operable Leaflet location picker on the report form.
    const photoInput = document.getElementById("photo");
    if (photoInput) {
        photoInput.addEventListener("change", () => {
            const file = photoInput.files?.[0];
            const preview = document.getElementById("photo-preview");
            const label = document.getElementById("upload-label");
            if (!file) {
                preview.hidden = true;
                preview.removeAttribute("src");
                label.textContent = "Choose a photo or take one now";
                return;
            }
            label.textContent = file.name;
            preview.src = URL.createObjectURL(file);
            preview.hidden = false;
        });
    }

    const locationMapNode = document.getElementById("report-location-map");
    if (locationMapNode && window.L) {
        const locationMap = L.map(locationMapNode, {
            scrollWheelZoom: false,
            keyboard: true,
        }).setView([20, 0], 2);
        L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
            maxZoom: 19,
            attribution:
                '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
        }).addTo(locationMap);
        let locationMarker = null;
        const latField = document.getElementById("latitude"),
            lngField = document.getElementById("longitude"),
            selectedLabel = document.getElementById("selected-location");
        const selectLocation = (latlng) => {
            latField.value = latlng.lat.toFixed(7);
            lngField.value = latlng.lng.toFixed(7);
            selectedLabel.textContent = `Location selected: ${latlng.lat.toFixed(5)}, ${latlng.lng.toFixed(5)}`;
            locationMapNode.setAttribute("aria-invalid", "false");
            if (locationMarker) locationMarker.setLatLng(latlng);
            else
                locationMarker = L.marker(latlng, {
                    draggable: true,
                    keyboard: true,
                    title: "Selected report location",
                }).addTo(locationMap);
            locationMarker
                .off("dragend")
                .on("dragend", (event) =>
                    selectLocation(event.target.getLatLng()),
                );
        };
        locationMap.on("click", (event) => selectLocation(event.latlng));
        [latField, lngField].forEach((field) =>
            field.addEventListener("change", () => {
                if (latField.value === "" || lngField.value === "") return;
                const point = L.latLng(
                    Number(latField.value),
                    Number(lngField.value),
                );
                if (
                    !Number.isFinite(point.lat) ||
                    !Number.isFinite(point.lng) ||
                    Math.abs(point.lat) > 90 ||
                    Math.abs(point.lng) > 180
                )
                    return;
                locationMap.setView(point, 16);
                selectLocation(point);
            }),
        );
        document
            .querySelector(".report-form-card")
            ?.addEventListener("submit", (event) => {
                if (!latField.value || !lngField.value) {
                    event.preventDefault();
                    locationMapNode.setAttribute("aria-invalid", "true");
                    selectedLabel.textContent =
                        "Please select the issue location on the map before submitting.";
                    locationMapNode.focus();
                }
            });
        if (latField.value && lngField.value) {
            const initial = L.latLng(
                Number(latField.value),
                Number(lngField.value),
            );
            locationMap.setView(initial, 16);
            selectLocation(initial);
        }
        const locateButton = document.getElementById("locate-me");
        locateButton?.addEventListener("click", () => {
            if (!navigator.geolocation) {
                selectedLabel.textContent =
                    "This browser does not provide location access. Select the map or enter coordinates instead.";
                return;
            }
            const localHost = ["localhost", "127.0.0.1", "::1"].includes(
                window.location.hostname,
            );
            if (window.isSecureContext === false && !localHost) {
                selectedLabel.textContent =
                    "Your browser only shares location on a secure connection. Open this page on localhost or enable HTTPS, then try again.";
                return;
            }

            locateButton.disabled = true;
            locateButton.setAttribute("aria-busy", "true");
            selectedLabel.textContent =
                "Finding your location… Allow location access if your browser asks.";
            let triedPreciseFix = false;
            const finish = () => {
                locateButton.disabled = false;
                locateButton.removeAttribute("aria-busy");
            };
            const showPosition = (position) => {
                const latitude = position.coords.latitude;
                const longitude = position.coords.longitude;
                if (!Number.isFinite(latitude) || !Number.isFinite(longitude)) {
                    finish();
                    selectedLabel.textContent =
                        "Your device returned an invalid location. Select the map or enter coordinates instead.";
                    return;
                }
                const point = L.latLng(latitude, longitude);
                locationMap.setView(point, 17);
                selectLocation(point);
                const accuracy = Number.isFinite(position.coords.accuracy)
                    ? ` (accuracy about ${Math.round(position.coords.accuracy)} m)`
                    : "";
                selectedLabel.textContent = `Your location is set. Latitude ${latField.value}, longitude ${lngField.value}${accuracy}.`;
                finish();
            };
            const showError = (error) => {
                if (error.code === 3 && !triedPreciseFix) {
                    triedPreciseFix = true;
                    selectedLabel.textContent =
                        "Taking longer than expected. Trying a more precise location…";
                    navigator.geolocation.getCurrentPosition(
                        showPosition,
                        showError,
                        {
                            enableHighAccuracy: true,
                            timeout: 20000,
                            maximumAge: 0,
                        },
                    );
                    return;
                }
                finish();
                if (error.code === 1) {
                    selectedLabel.textContent =
                        "Location permission was denied. Allow location for this site in your browser settings, or select the map / enter coordinates instead.";
                } else if (error.code === 2) {
                    selectedLabel.textContent =
                        "Your device could not determine a location. Turn on device location or Wi-Fi, then try again—or select the map / enter coordinates.";
                } else {
                    selectedLabel.textContent =
                        "We could not get a location in time. Try again outdoors, or select the map / enter coordinates instead.";
                }
            };
            navigator.geolocation.getCurrentPosition(showPosition, showError, {
                enableHighAccuracy: false,
                timeout: 15000,
                maximumAge: 120000,
            });
        });
        // The user is on the report form and asked to use their real location; request it here.
        locateButton?.click();
        window.setTimeout(() => locationMap.invalidateSize(), 80);
    }

    const dashboardNav = document.getElementById("dashboard-nav");
    if (dashboardNav) {
        const navLinks = dashboardNav.querySelectorAll(
            ".nav-item[data-section]",
        );
        const setNavActive = (link) =>
            navLinks.forEach((item) => {
                const active = item === link;
                item.classList.toggle("active", active);
                if (active) item.setAttribute("aria-current", "page");
                else item.removeAttribute("aria-current");
            });
        navLinks.forEach((link) =>
            link.addEventListener("click", () => setNavActive(link)),
        );
        const hashSection = window.location.hash.slice(1);
        const initialLink = Array.from(navLinks).find(
            (link) => link.dataset.section === hashSection,
        );
        if (initialLink) setNavActive(initialLink);
    }

    const reports = window.communityReports || [];
    const mapNode = document.getElementById("issue-map");
    if (!mapNode || !window.L) {
        if (mapNode)
            mapNode.innerHTML =
                '<p class="map-fallback">The interactive map could not load. Use the mapped reports list below to view each location in Google Maps.</p>';
        return;
    }

    const map = L.map(mapNode, {
        scrollWheelZoom: false,
        zoomControl: true,
        keyboard: true,
        preferCanvas: true,
    }).setView([20, 0], 2);
    map.setMinZoom(11);
    L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
        maxZoom: 19,
        attribution:
            '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener noreferrer">OpenStreetMap</a> contributors',
    }).addTo(map);

    const locateMapButton = document.getElementById("map-locate-me");
    const mapLocationMessage = document.getElementById("map-location-message");
    if (locateMapButton && mapLocationMessage) {
        let currentLocationMarker = null;
        let currentAccuracyCircle = null;
        locateMapButton.addEventListener("click", () => {
            if (!navigator.geolocation) {
                mapLocationMessage.textContent =
                    "Location is unavailable in this browser.";
                return;
            }
            const localHost = ["localhost", "127.0.0.1", "::1"].includes(
                window.location.hostname,
            );
            if (window.isSecureContext === false && !localHost) {
                mapLocationMessage.textContent =
                    "Location needs a secure page. Open FixMyBlock on localhost or HTTPS, then try again.";
                return;
            }

            locateMapButton.disabled = true;
            locateMapButton.setAttribute("aria-busy", "true");
            mapLocationMessage.textContent =
                "Finding your location… Allow location access if your browser asks.";
            let retryingPreciseFix = false;
            const finish = () => {
                locateMapButton.disabled = false;
                locateMapButton.removeAttribute("aria-busy");
            };
            const success = (position) => {
                const { latitude, longitude, accuracy } = position.coords;
                if (!Number.isFinite(latitude) || !Number.isFinite(longitude)) {
                    finish();
                    mapLocationMessage.textContent =
                        "Your device returned an invalid location. Try again or use the map controls.";
                    return;
                }
                const point = L.latLng(latitude, longitude);
                map.setView(point, 17, { animate: !reducedMotion });
                if (currentAccuracyCircle) currentAccuracyCircle.remove();
                if (currentLocationMarker) currentLocationMarker.remove();
                if (Number.isFinite(accuracy) && accuracy > 0) {
                    currentAccuracyCircle = L.circle(point, {
                        radius: accuracy,
                        color: "#4975c7",
                        weight: 1,
                        fillColor: "#6b91df",
                        fillOpacity: 0.12,
                    }).addTo(map);
                }
                currentLocationMarker = L.circleMarker(point, {
                    radius: 8,
                    color: "#fff",
                    weight: 3,
                    fillColor: "#426dc0",
                    fillOpacity: 1,
                }).addTo(map);
                currentLocationMarker
                    .bindPopup("<strong>Your location</strong>")
                    .openPopup();
                const coordinateLabel = `${latitude.toFixed(5)}, ${longitude.toFixed(5)}`;
                document
                    .querySelectorAll(".current-area-title")
                    .forEach((label) => {
                        label.textContent = "You are here";
                    });
                document
                    .querySelectorAll(".current-area-detail")
                    .forEach((label) => {
                        label.textContent = `Device location · ${coordinateLabel}`;
                    });
                const googleMapLink = document.getElementById("open-area-map");
                if (googleMapLink)
                    googleMapLink.href = `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(`${latitude},${longitude}`)}`;
                mapNode.setAttribute(
                    "aria-label",
                    `Interactive map centered on your current location at ${coordinateLabel}, showing community reports`,
                );
                mapLocationMessage.textContent = `Map centered on your location (${coordinateLabel})${Number.isFinite(accuracy) ? ` · accuracy about ${Math.round(accuracy)} m` : ""}.`;
                finish();
            };
            const failure = (error) => {
                if (error.code === 3 && !retryingPreciseFix) {
                    retryingPreciseFix = true;
                    mapLocationMessage.textContent =
                        "Taking longer than expected. Trying a more precise location…";
                    navigator.geolocation.getCurrentPosition(success, failure, {
                        enableHighAccuracy: true,
                        timeout: 20000,
                        maximumAge: 0,
                    });
                    return;
                }
                finish();
                if (error.code === 1)
                    mapLocationMessage.textContent =
                        "Location permission was denied. Allow location for this site in your browser settings, then try again.";
                else if (error.code === 2)
                    mapLocationMessage.textContent =
                        "Your device could not determine a location. Turn on device location or Wi-Fi and try again.";
                else
                    mapLocationMessage.textContent =
                        "We could not get a location in time. Try again outdoors or use the map controls.";
            };
            navigator.geolocation.getCurrentPosition(success, failure, {
                enableHighAccuracy: false,
                timeout: 15000,
                maximumAge: 120000,
            });
        });
        // Center on the user's real location; the browser still controls the permission prompt.
        locateMapButton.click();
    }

    const markerById = new Map();
    const statusClass = (status) =>
        status === "Resolved"
            ? "resolved-marker"
            : status === "In progress"
                ? "progress-marker"
                : "reported-marker";
    reports.forEach((report) => {
        if (
            !Number.isFinite(Number(report.latitude)) ||
            !Number.isFinite(Number(report.longitude))
        )
            return;
        const icon = L.divIcon({
            className: "",
            html: `<span class="custom-marker ${statusClass(report.status)}" aria-hidden="true"><span></span></span>`,
            iconSize: [30, 34],
            iconAnchor: [15, 32],
            popupAnchor: [0, -29],
        });
        const marker = L.marker(
            [Number(report.latitude), Number(report.longitude)],
            {
                icon,
                title: `${report.title}, ${report.status}, ${report.address}`,
                alt: `${report.title}, ${report.status}`,
            },
        ).addTo(map);
        const googleUrl = `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(`${report.latitude},${report.longitude}`)}`;
        const photo = report.image_url
            ? `<img class="popup-photo" src="${escapeHtml(report.image_url)}" alt="Report photo">`
            : "";
        marker.bindPopup(
            `${photo}<div class="popup-title">${escapeHtml(report.title)}</div><div class="popup-meta">${escapeHtml(report.address)}</div><span class="popup-status">${escapeHtml(report.status)}</span><br><button type="button" class="popup-detail-button" data-open-report="${escapeHtml(report.id)}">View report &amp; actions</button><br><a class="popup-map-link" href="${googleUrl}" target="_blank" rel="noopener noreferrer">Open in Google Maps ↗</a>`,
        );
        markerById.set(String(report.id), marker);
    });

    const focusReport = (id) => {
        const marker = markerById.get(String(id));
        if (!marker) return;
        map.setView(marker.getLatLng(), Math.max(map.getZoom(), 16), {
            animate: !reducedMotion,
        });
        marker.openPopup();
        document
            .querySelectorAll("[data-report-id].map-list-button")
            .forEach((button) =>
                button.setAttribute(
                    "aria-pressed",
                    button.dataset.reportId === String(id) ? "true" : "false",
                ),
            );
    };
    document
        .querySelectorAll(".map-list-button")
        .forEach((button) =>
            button.addEventListener("click", () =>
                focusReport(button.dataset.reportId),
            ),
        );

    const dialog = document.getElementById("report-dialog");
    const dialogContent = document.getElementById("dialog-content");
    const showReport = (report) => {
        if (!report || !dialog || !dialogContent) return;
        focusReport(report.id);
        const photo = report.image_url
            ? `<img class="dialog-photo" src="${escapeHtml(report.image_url)}" alt="Photo for ${escapeHtml(report.title)}">`
            : "";
        const googleUrl = `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(`${report.latitude},${report.longitude}`)}`;
        let resolutionAction = "";
        if (report.status === "Resolved") {
            resolutionAction =
                '<p class="resolved-thanks">✓ Neighbors have confirmed this issue is resolved.</p>';
        } else if (window.canSuggestResolution) {
            const url = window.resolutionUrlTemplate.replace(
                "__REPORT_ID__",
                encodeURIComponent(report.id),
            );
            resolutionAction = `<a class="resolution-action-link" href="${url}">Suggest this issue is resolved <span aria-hidden="true">→</span><small>Add a photo; a moderator will review it. Approved fixes earn 10 credits.</small></a>`;
        } else {
            resolutionAction = `<a class="resolution-action-link" href="${window.loginUrl}">Sign in to suggest a fix <span aria-hidden="true">→</span><small>Choose this issue and share a photo of the completed repair.</small></a>`;
        }
        dialogContent.innerHTML = `${photo}<p class="eyebrow">${escapeHtml(report.category)}</p><h2 id="dialog-title">${escapeHtml(report.title)}</h2><p class="dialog-description">${escapeHtml(report.description)}</p><p class="dialog-address">${escapeHtml(report.address)}</p><div class="dialog-meta"><span class="status-pill ${report.status === "Resolved" ? "status-resolved" : report.status === "In progress" ? "status-progress" : "status-reported"}"><span aria-hidden="true"></span>${escapeHtml(report.status)}</span><span>Reported by ${escapeHtml(report.reported_by)}</span></div><a class="dialog-map-link" href="${googleUrl}" target="_blank" rel="noopener noreferrer">Open location in Google Maps ↗</a>${resolutionAction}`;
        if (!dialog.open) dialog.showModal();
    };
    document.querySelectorAll(".report-title-button").forEach((button) =>
        button.addEventListener("click", () => {
            const report = reports.find(
                (item) => String(item.id) === String(button.dataset.reportId),
            );
            showReport(report);
        }),
    );
    document.addEventListener("click", (event) => {
        const button = event.target.closest("[data-open-report]");
        if (!button) return;
        const report = reports.find(
            (item) => String(item.id) === String(button.dataset.openReport),
        );
        showReport(report);
    });

    if (markerById.size) {
        const group = L.featureGroup(Array.from(markerById.values()));
        map.fitBounds(group.getBounds().pad(0.16), { maxZoom: 15 });
    }
});
