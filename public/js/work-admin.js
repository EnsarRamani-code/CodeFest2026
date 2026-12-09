document.addEventListener("DOMContentLoaded", () => {
    const reportSelect = document.getElementById("work-report");
    const photoInput = document.getElementById("work-photo");
    const beforeImage = document.getElementById("work-before-preview");
    const beforePlaceholder = document.getElementById("work-before-placeholder");
    const afterImage = document.getElementById("work-after-preview");
    const afterPlaceholder = document.getElementById("work-after-placeholder");
    const picker = document.getElementById("work-report-picker");
    const openPicker = document.getElementById("open-work-report-map");
    const closePicker = picker?.querySelector("[data-close-work-report-picker]");
    const mapNode = document.getElementById("work-report-picker-map");
    const pickerStatus = document.getElementById("work-report-picker-status");
    if (!reportSelect || !photoInput) return;

    reportSelect.addEventListener("change", () => {
        const selectedReport = reportSelect.selectedOptions[0];
        const photoUrl = selectedReport?.dataset.photoUrl;
        if (photoUrl) {
            beforeImage.src = photoUrl;
            beforeImage.hidden = false;
            beforePlaceholder.hidden = true;
        } else {
            beforeImage.removeAttribute("src");
            beforeImage.hidden = true;
            beforePlaceholder.hidden = false;
        }
    });
    reportSelect.dispatchEvent(new Event("change"));

    let pickerMap = null;
    let mapMarkers = [];
    const mapReports = (window.workReportMapData || []).map((report) => ({
        ...report,
        latitude: Number(report.latitude),
        longitude: Number(report.longitude),
    })).filter((report) => Number.isFinite(report.latitude) && Number.isFinite(report.longitude));

    const initializePickerMap = () => {
        if (pickerMap || !mapNode || !window.L) return;
        pickerMap = L.map(mapNode, { scrollWheelZoom: true, zoomControl: true }).setView([42.66, 21.16], 8);
        L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
            maxZoom: 19,
            attribution: "&copy; OpenStreetMap contributors",
        }).addTo(pickerMap);

        const bounds = [];
        mapReports.forEach((report) => {
            const normalizedStatus = String(report.status).trim().toLowerCase();
            const markerStatusClass = normalizedStatus === "in progress"
                ? "progress-marker"
                : normalizedStatus === "resolved" || normalizedStatus === "finished" || normalizedStatus === "completed"
                    ? "resolved-marker"
                    : "reported-marker";
            const icon = L.divIcon({
                className: "",
                html: `<span class="custom-marker ${markerStatusClass}" aria-hidden="true"><span></span></span>`,
                iconSize: [30, 34],
                iconAnchor: [15, 32],
                popupAnchor: [0, -29],
            });
            const marker = L.marker([report.latitude, report.longitude], {
                icon,
                title: `${report.title}, ${report.status}, ${report.address || ""}`,
                alt: `${report.title}, ${report.status}`,
            }).addTo(pickerMap);
            const popup = document.createElement("div");
            popup.className = "work-report-popup";
            const title = document.createElement("strong");
            title.className = "work-report-popup-title";
            title.textContent = report.title;
            const address = document.createElement("span");
            address.textContent = `${report.status} · ${report.address || "Location not provided"}`;
            const chooseButton = document.createElement("button");
            chooseButton.type = "button";
            chooseButton.className = "work-report-popup-select";
            chooseButton.textContent = "Choose this report";
            chooseButton.addEventListener("click", () => {
                reportSelect.value = String(report.id);
                reportSelect.dispatchEvent(new Event("change", { bubbles: true }));
                if (pickerStatus) pickerStatus.textContent = `${report.title} selected for the work update.`;
                picker?.close();
                reportSelect.focus();
            });
            popup.append(title, address, chooseButton);
            marker.bindPopup(popup);
            mapMarkers.push({ id: String(report.id), marker });
            bounds.push([report.latitude, report.longitude]);
        });

        if (bounds.length > 1) pickerMap.fitBounds(bounds, { padding: [28, 28], maxZoom: 14 });
        else if (bounds.length === 1) pickerMap.setView(bounds[0], 14);
        else if (pickerStatus) pickerStatus.textContent = "No reports with map coordinates are available.";
    };

    openPicker?.addEventListener("click", () => {
        if (!picker) return;
        picker.showModal();
        initializePickerMap();
        window.setTimeout(() => {
            pickerMap?.invalidateSize();
            const chosen = mapMarkers.find((item) => item.id === reportSelect.value);
            if (chosen) pickerMap?.setView(chosen.marker.getLatLng(), Math.max(pickerMap.getZoom(), 14));
        }, 80);
    });
    closePicker?.addEventListener("click", () => picker.close());
    picker?.addEventListener("click", (event) => {
        if (event.target === picker) picker.close();
    });

    let previewUrl = null;
    photoInput.addEventListener("change", () => {
        if (previewUrl) URL.revokeObjectURL(previewUrl);
        previewUrl = null;
        const file = photoInput.files?.[0];
        if (!file) {
            afterImage.removeAttribute("src");
            afterImage.hidden = true;
            afterPlaceholder.hidden = false;
            return;
        }
        previewUrl = URL.createObjectURL(file);
        afterImage.src = previewUrl;
        afterImage.hidden = false;
        afterPlaceholder.hidden = true;
    });
});
