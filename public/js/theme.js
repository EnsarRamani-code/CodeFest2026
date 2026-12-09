(() => {
    const root = document.documentElement;
    const themeKey = "fixmyblock-theme";
    const zoomKey = "fixmyblock-content-zoom";
    const scriptUrl = document.currentScript?.src;
    const imageUrl = (name) =>
        scriptUrl
            ? new URL(`../images/${name}`, scriptUrl).href
            : new URL(`/images/${name}`, window.location.origin).href;
    const darkIcon = imageUrl("settings-dark-mode.png");
    const lightIcon = imageUrl("settings-light-mode.png");

    const stored = (key) => {
        try {
            return localStorage.getItem(key);
        } catch (_) {
            return null;
        }
    };
    const save = (key, value) => {
        try {
            localStorage.setItem(key, value);
        } catch (_) {
            /* Keep the current page selection if storage is unavailable. */
        }
    };

    const button = document.createElement("button");
    button.type = "button";
    button.className = "theme-toggle appearance-toggle";
    button.setAttribute("aria-label", "Open appearance settings. Hold and drag to move this button.");
    button.setAttribute("aria-haspopup", "dialog");
    button.setAttribute("aria-expanded", "false");
    button.setAttribute("aria-controls", "appearance-dialog");
    button.innerHTML = '<img class="appearance-toggle-icon" alt="" aria-hidden="true">';

    const dialog = document.createElement("dialog");
    dialog.id = "appearance-dialog";
    dialog.className = "appearance-dialog";
    dialog.setAttribute("aria-labelledby", "appearance-title");
    dialog.innerHTML = `
        <div class="appearance-dialog-heading">
            <h2 id="appearance-title">Appearance</h2>
            <button type="button" class="appearance-close" aria-label="Close appearance settings">×</button>
        </div>
        <div class="appearance-themes" role="group" aria-label="Color theme">
            <button type="button" class="appearance-choice" data-set-theme="light">
                <span class="appearance-choice-icon appearance-choice-icon-light" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"/></svg></span>
                <span>Light mode</span>
            </button>
            <button type="button" class="appearance-choice" data-set-theme="dark">
                <span class="appearance-choice-icon appearance-choice-icon-dark" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M20.2 15.1A8.5 8.5 0 0 1 8.9 3.8 8.7 8.7 0 1 0 20.2 15.1Z"/></svg></span>
                <span>Dark mode</span>
            </button>
        </div>
        <div class="appearance-size">
            <label for="content-size-slider">Content size <output id="content-size-value" for="content-size-slider" aria-live="polite">100%</output></label>
            <div class="appearance-size-controls"><span>80%</span><input id="content-size-slider" type="range" min="80" max="150" step="5" value="100" aria-label="Content size"><span>150%</span></div>
        </div>
        <a class="appearance-account-link" href="/account"><span aria-hidden="true">⚙</span> Account settings <span aria-hidden="true">↗</span></a>`;

    document.body.append(button, dialog);

    const positionKey = "fixmyblock-appearance-button-position";
    const clamp = (value, min, max) => Math.max(min, Math.min(max, value));
    const applyPosition = (left, top, persist = false) => {
        const bounds = button.getBoundingClientRect();
        const x = clamp(left, 8, Math.max(8, window.innerWidth - bounds.width - 8));
        const y = clamp(top, 8, Math.max(8, window.innerHeight - bounds.height - 8));
        button.style.left = `${x}px`;
        button.style.top = `${y}px`;
        button.style.right = "auto";
        button.style.bottom = "auto";
        if (persist) save(positionKey, JSON.stringify({ left: x, top: y }));
    };
    try {
        const savedPosition = JSON.parse(localStorage.getItem(positionKey) || "null");
        if (Number.isFinite(savedPosition?.left) && Number.isFinite(savedPosition?.top)) {
            requestAnimationFrame(() => applyPosition(savedPosition.left, savedPosition.top));
        }
    } catch (_) { /* Use the default bottom-corner position. */ }

    let pointerStart = null;
    let holdTimer = null;
    let dragStarted = false;
    let suppressClick = false;
    button.addEventListener("pointerdown", (event) => {
        if (event.button !== 0) return;
        const rect = button.getBoundingClientRect();
        pointerStart = {
            id: event.pointerId,
            x: event.clientX,
            y: event.clientY,
            left: rect.left,
            top: rect.top,
        };
        dragStarted = false;
        holdTimer = window.setTimeout(() => {
            if (!pointerStart) return;
            dragStarted = true;
            suppressClick = true;
            button.classList.add("is-dragging");
            button.style.touchAction = "none";
        }, 260);
        button.setPointerCapture?.(event.pointerId);
    });
    button.addEventListener("pointermove", (event) => {
        if (!pointerStart || pointerStart.id !== event.pointerId || !dragStarted) return;
        applyPosition(pointerStart.left + event.clientX - pointerStart.x, pointerStart.top + event.clientY - pointerStart.y);
    });
    const finishDrag = (event) => {
        if (!pointerStart || pointerStart.id !== event.pointerId) return;
        window.clearTimeout(holdTimer);
        if (dragStarted) {
            const rect = button.getBoundingClientRect();
            applyPosition(rect.left, rect.top, true);
        }
        pointerStart = null;
        dragStarted = false;
        button.classList.remove("is-dragging");
        button.style.touchAction = "";
    };
    button.addEventListener("pointerup", finishDrag);
    button.addEventListener("pointercancel", finishDrag);
    button.addEventListener("click", (event) => {
        if (suppressClick) {
            event.preventDefault();
            event.stopImmediatePropagation();
            suppressClick = false;
            return;
        }
        dialog.showModal();
        button.setAttribute("aria-expanded", "true");
    });
    window.addEventListener("resize", () => {
        if (button.style.left && button.style.top) {
            const rect = button.getBoundingClientRect();
            applyPosition(rect.left, rect.top, true);
        }
    });

    const icon = button.querySelector(".appearance-toggle-icon");
    const choices = Array.from(dialog.querySelectorAll("[data-set-theme]"));
    const applyTheme = (theme, persist = true) => {
        const current = theme === "dark" ? "dark" : "light";
        root.dataset.theme = current;
        if (persist) save(themeKey, current);
        icon.src = current === "dark" ? lightIcon : darkIcon;
        icon.alt = "";
        choices.forEach((choice) => {
            const selected = choice.dataset.setTheme === current;
            choice.setAttribute("aria-pressed", String(selected));
            choice.classList.toggle("is-active", selected);
        });
    };

    applyTheme(stored(themeKey) || root.dataset.theme || "light", false);

    const slider = dialog.querySelector("#content-size-slider");
    const output = dialog.querySelector("#content-size-value");
    const readZoom = () => {
        const value = Number.parseInt(stored(zoomKey) || "100", 10);
        return Number.isFinite(value)
            ? Math.min(150, Math.max(80, Math.round(value / 5) * 5))
            : 100;
    };
    const applyZoom = (value, persist = true) => {
        const zoom = Math.min(150, Math.max(80, Number(value)));
        root.style.zoom = `${zoom}%`;
        slider.value = String(zoom);
        output.value = `${zoom}%`;
        output.textContent = `${zoom}%`;
        if (persist) save(zoomKey, String(zoom));
    };
    applyZoom(readZoom(), false);

    dialog.querySelector(".appearance-close").addEventListener("click", () => dialog.close());
    dialog.addEventListener("close", () => button.setAttribute("aria-expanded", "false"));
    dialog.addEventListener("click", (event) => {
        if (event.target === dialog) dialog.close();
    });
    choices.forEach((choice) =>
        choice.addEventListener("click", () => applyTheme(choice.dataset.setTheme)),
    );
    slider.addEventListener("input", () => applyZoom(slider.value));
})();

// Shared accessible icon rail for every page that uses the application sidebar.
(() => {
    const storageKey = "fixmyblock-sidebar-expanded";
    const mobile = window.matchMedia("(max-width: 760px)");
    const readPreference = () => {
        try { return localStorage.getItem(storageKey) === "true"; } catch (_) { return false; }
    };
    const savePreference = (value) => {
        try { localStorage.setItem(storageKey, String(value)); } catch (_) { /* Keep the current-page state. */ }
    };

    document.querySelectorAll(".app-shell .sidebar").forEach((sidebar) => {
        const shell = sidebar.closest(".app-shell");
        if (!shell || sidebar.dataset.collapseReady === "true") return;
        sidebar.dataset.collapseReady = "true";

        let header = sidebar.querySelector(":scope > .sidebar-header");
        const brand = sidebar.querySelector(":scope > .brand");
        if (!header) {
            header = document.createElement("div");
            header.className = "sidebar-header";
            sidebar.insertBefore(header, sidebar.firstChild);
        }
        if (brand && brand.parentElement !== header) header.appendChild(brand);

        const toggle = document.createElement("button");
        toggle.type = "button";
        toggle.className = "sidebar-collapse-toggle";
        toggle.setAttribute("aria-controls", sidebar.querySelector(".nav-list")?.id || "main-navigation");
        toggle.innerHTML = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m14.5 5-7 7 7 7"/></svg><span class="sr-only">Expand sidebar</span>';
        header.appendChild(toggle);

        const nav = sidebar.querySelector(".nav-list");
        if (nav && !nav.id) nav.id = "main-navigation";
        nav?.querySelectorAll(".nav-item").forEach((link) => {
            const icon = link.querySelector(".nav-icon");
            const label = [...link.childNodes].filter((node) => node.nodeType === Node.TEXT_NODE).map((node) => node.textContent.trim()).filter(Boolean).join(" ");
            const count = link.querySelector(".nav-count")?.textContent.trim();
            const name = [label, count].filter(Boolean).join(" ") || link.textContent.trim();
            if (name && !link.hasAttribute("aria-label")) link.setAttribute("aria-label", name);
            if (icon) icon.setAttribute("aria-hidden", "true");
        });

        let scrim = null;
        if (mobile.matches) {
            scrim = document.createElement("button");
            scrim.type = "button";
            scrim.className = "sidebar-scrim";
            scrim.setAttribute("aria-label", "Close navigation sidebar");
            scrim.tabIndex = -1;
            shell.appendChild(scrim);
        } else {
            scrim = shell.querySelector(":scope > .sidebar-scrim");
            if (!scrim) {
                scrim = document.createElement("button");
                scrim.type = "button";
                scrim.className = "sidebar-scrim";
                scrim.setAttribute("aria-label", "Close navigation sidebar");
                scrim.tabIndex = -1;
                shell.appendChild(scrim);
            }
        }

        const setExpanded = (expanded, persist = !mobile.matches) => {
            shell.classList.toggle("sidebar-expanded", expanded);
            shell.classList.toggle("sidebar-collapsed", !expanded);
            toggle.setAttribute("aria-expanded", String(expanded));
            toggle.setAttribute("aria-label", expanded ? "Collapse sidebar" : "Expand sidebar");
            toggle.querySelector(".sr-only").textContent = expanded ? "Collapse sidebar" : "Expand sidebar";
            if (persist) savePreference(expanded);
            if (mobile.matches) document.body.classList.toggle("sidebar-open", expanded);
        };

        setExpanded(mobile.matches ? false : readPreference(), false);
        toggle.addEventListener("click", () => setExpanded(!shell.classList.contains("sidebar-expanded")));
        scrim.addEventListener("click", () => setExpanded(false));
        nav?.addEventListener("click", (event) => {
            if (mobile.matches && event.target.closest("a, button")) setExpanded(false);
        });
        document.addEventListener("keydown", (event) => {
            if (event.key === "Escape" && shell.classList.contains("sidebar-expanded")) {
                setExpanded(false);
                toggle.focus();
            }
        });
        mobile.addEventListener?.("change", (event) => setExpanded(event.matches ? false : readPreference(), false));
    });
})();
