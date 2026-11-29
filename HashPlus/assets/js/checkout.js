/**
 * Checkout page: renders the server-verified order summary and submits the order.
 */
(() => {
    "use strict";
    const { Cart, api, money, escapeHtml, showToast, closeCart, ready } = window.BvlgariCart;
    const $ = (s) => document.querySelector(s);

    const form = $("#checkout-form");
    const errorsBox = $("#checkout-errors");
    const submitBtn = $("#place-order");

    async function renderSummary() {
        const empty = Cart.items.length === 0;
        $("#checkout-empty").hidden = !empty;
        $("#checkout-content").hidden = empty;
        if (empty) return;

        $("#summary-list").innerHTML = Cart.items
            .map(
                (i) => `<li>
                    <img src="${escapeHtml(i.image)}" alt="">
                    <div class="flex-grow-1"><strong>${escapeHtml(i.name)}</strong>
                        <small class="d-block text-muted">${money(i.price)} × ${i.quantity}</small></div>
                    <span>${money(i.price * i.quantity)}</span>
                </li>`
            )
            .join("");

        // Totals always come from the server.
        const { ok, data } = await api("api/cart.php", { items: Cart.items.map(({ id, quantity }) => ({ id, quantity })) });
        if (!ok) return;
        $("#sum-subtotal").textContent = money(data.subtotal);
        $("#sum-shipping").textContent = data.shipping > 0 ? money(data.shipping) : "Free";
        $("#sum-total").textContent = money(data.total);
    }

    function setFieldErrors(fields = {}) {
        form.querySelectorAll(".is-invalid").forEach((el) => el.classList.remove("is-invalid"));
        Object.entries(fields).forEach(([name, msg]) => {
            const input = form.elements[name];
            if (!input) return;
            input.classList.add("is-invalid");
            const fb = input.parentElement.querySelector(".invalid-feedback");
            if (fb) fb.textContent = msg;
        });
        const first = form.querySelector(".is-invalid");
        first?.focus();
    }

    function clientValidate() {
        const errors = {};
        const v = (n) => form.elements[n].value.trim();
        if (v("customer_name").length < 3) errors.customer_name = "Please enter your full name.";
        if (!/^\S+@\S+\.\S+$/.test(v("customer_email"))) errors.customer_email = "Please enter a valid email address.";
        if (!/^\+?[0-9\s-]{8,18}$/.test(v("customer_phone"))) errors.customer_phone = "Please enter a valid phone number.";
        if (!v("customer_city")) errors.customer_city = "Please choose your city.";
        if (v("customer_address").length < 5) errors.customer_address = "Please enter your full address.";
        return errors;
    }

    function setLoading(on) {
        submitBtn.disabled = on;
        submitBtn.querySelector(".spinner-border").hidden = !on;
        submitBtn.querySelector(".btn-label").textContent = on ? "Placing order…" : "Place order";
    }

    form?.addEventListener("submit", async (e) => {
        e.preventDefault();
        errorsBox.hidden = true;

        const errors = clientValidate();
        setFieldErrors(errors);
        if (Object.keys(errors).length) return;
        if (!Cart.items.length) return showToast("Your cart is empty.", "error");

        setLoading(true);
        const payload = Object.fromEntries(new FormData(form));
        payload.items = Cart.items.map(({ id, quantity }) => ({ id, quantity }));

        try {
            const { ok, data } = await api("api/checkout.php", payload);
            if (ok) {
                Cart.clear();
                window.location.href = data.redirect;
                return;
            }
            setFieldErrors(data.fields || {});
            errorsBox.innerHTML = `<p>${escapeHtml(data.message)}</p>`;
            errorsBox.hidden = false;
            if (!data.fields) await Cart.sync().then(renderSummary); // stock changed, refresh
        } catch {
            errorsBox.innerHTML = "<p>Network error. Please check your connection and try again.</p>";
            errorsBox.hidden = false;
        }
        setLoading(false);
    });

    document.addEventListener("cart:change", renderSummary);
    closeCart();
    ready.finally(renderSummary);
})();
