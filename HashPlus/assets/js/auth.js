/** Login / register page enhancements: show-password toggle and password strength meter. */
(() => {
    "use strict";

    document.querySelectorAll(".toggle-password").forEach((btn) => {
        btn.addEventListener("click", () => {
            const input = btn.parentElement.querySelector("input");
            const show = input.type === "password";
            input.type = show ? "text" : "password";
            btn.setAttribute("aria-label", show ? "Hide password" : "Show password");
            btn.querySelector("i").className = `fas fa-${show ? "eye-slash" : "eye"}`;
        });
    });

    const pw = document.querySelector('input[name="password"][autocomplete="new-password"]');
    const bar = document.querySelector(".strength span");
    if (pw && bar) {
        pw.addEventListener("input", () => {
            const v = pw.value;
            let score = 0;
            if (v.length >= 8) score++;
            if (/[A-Za-z]/.test(v) && /\d/.test(v)) score++;
            if (/[A-Z]/.test(v) && /[a-z]/.test(v)) score++;
            if (/[^A-Za-z0-9]/.test(v) || v.length >= 12) score++;
            bar.style.width = `${(score / 4) * 100}%`;
            bar.dataset.level = String(score);
        });
    }

    // Auto-dismiss flash messages on auth pages
    document.querySelectorAll(".flash").forEach((el) => setTimeout(() => el.classList.add("fade-out"), 5000));
})();
