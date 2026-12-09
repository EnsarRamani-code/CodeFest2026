(() => {
    const root = document.documentElement;
    const key = "fixmyblock-theme";
    const readTheme = () => (root.dataset.theme === "dark" ? "dark" : "light");
    const applyTheme = (theme, persist = true) => {
        root.dataset.theme = theme;
        if (persist) {
            try {
                localStorage.setItem(key, theme);
            } catch (_) {
                /* Keep the selected theme for this page. */
            }
        }
        const button = document.querySelector("[data-theme-toggle]");
        if (button) {
            const dark = theme === "dark";
            button.textContent = dark ? "☀ Light mode" : "☾ Dark mode";
            button.setAttribute(
                "aria-label",
                dark ? "Switch to light mode" : "Switch to dark mode",
            );
            button.setAttribute("aria-pressed", String(dark));
        }
    };

    const button = document.createElement("button");
    button.type = "button";
    button.className = "theme-toggle";
    button.dataset.themeToggle = "";
    button.textContent = "☾ Dark mode";
    button.setAttribute("aria-label", "Switch to dark mode");
    button.setAttribute("aria-pressed", "false");
    button.addEventListener("click", () =>
        applyTheme(readTheme() === "dark" ? "light" : "dark"),
    );
    document.body.append(button);
    applyTheme(readTheme(), false);
})();
