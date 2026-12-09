document.addEventListener("DOMContentLoaded", () => {
    const dialog = document.getElementById("admin-action-confirm");
    const title = document.getElementById("admin-action-confirm-title");
    const description = document.getElementById("admin-action-confirm-description");
    const acceptButton = dialog?.querySelector("[data-admin-confirm-accept]");
    const cancelButton = dialog?.querySelector("[data-admin-confirm-cancel]");
    if (!dialog || !title || !description || !acceptButton || !cancelButton) return;

    let pendingForm = null;
    document.addEventListener("submit", (event) => {
        const form = event.target instanceof HTMLFormElement
            ? event.target
            : event.target.closest?.("form[data-confirm-title]");
        if (!form?.matches("form[data-confirm-title]")) return;
        if (form.dataset.confirmedByDialog === "true") {
            delete form.dataset.confirmedByDialog;
            return;
        }

        event.preventDefault();
        pendingForm = form;
        title.textContent = form.dataset.confirmTitle || "Confirm this change?";
        description.textContent = form.dataset.confirmMessage || "Please review the action before continuing.";
        acceptButton.textContent = form.dataset.confirmLabel || "Continue";
        acceptButton.classList.toggle("admin-confirm-danger", form.dataset.confirmTone === "danger");
        dialog.showModal();
    });

    acceptButton.addEventListener("click", () => {
        if (!pendingForm) return;
        const form = pendingForm;
        pendingForm = null;
        form.dataset.confirmedByDialog = "true";
        dialog.close();
        form.requestSubmit();
    });
    cancelButton.addEventListener("click", () => dialog.close());
    dialog.addEventListener("click", (event) => {
        if (event.target === dialog) dialog.close();
    });
    dialog.addEventListener("close", () => {
        pendingForm = null;
    });
});
