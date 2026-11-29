/** Admin panel helpers. */
(() => {
    "use strict";

    // Confirm destructive actions: <button data-confirm="Are you sure?">
    // With data-confirm-if="value", only confirm when the form's <select> has that value.
    document.addEventListener("click", (e) => {
        const btn = e.target.closest("[data-confirm]");
        if (!btn) return;
        const onlyIf = btn.dataset.confirmIf;
        if (onlyIf) {
            const select = btn.form?.querySelector("select");
            if (!select || select.value !== onlyIf) return;
        }
        if (!window.confirm(btn.dataset.confirm)) e.preventDefault();
    });

    // Clickable table rows
    document.querySelectorAll("tr.row-link").forEach((row) => {
        row.addEventListener("click", (e) => {
            if (e.target.closest("a, button, form")) return;
            window.location.href = row.dataset.href;
        });
    });

    // Live image preview on the product form
    const file = document.getElementById("image");
    const preview = document.getElementById("image-preview");
    file?.addEventListener("change", () => {
        const f = file.files?.[0];
        if (f && preview) preview.src = URL.createObjectURL(f);
    });

    document.querySelectorAll(".flash").forEach((el) => setTimeout(() => el.classList.add("fade-out"), 5000));
})();
