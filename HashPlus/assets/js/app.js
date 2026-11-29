/**
 * Bvlgari storefront - cart, UI feedback and small enhancements.
 * No dependencies besides Bootstrap's bundle (for the navbar collapse / dropdowns).
 */
(() => {
    "use strict";

    const APP = window.APP || { currency: "SAR", freeShippingThreshold: 0, baseUrl: "" };
    const STORAGE_KEY = "bvlgari_cart_v2";
    const $ = (sel, root = document) => root.querySelector(sel);
    const $$ = (sel, root = document) => [...root.querySelectorAll(sel)];

    // ------------------------------------------------------------------ Utils

    const money = (n) =>
        Number(n || 0).toLocaleString("en-US", { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + " " + APP.currency;

    const escapeHtml = (s) =>
        String(s ?? "").replace(/[&<>"']/g, (c) => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c]));

    const csrf = () => $('meta[name="csrf-token"]')?.content || "";

    const api = async (path, body) => {
        const res = await fetch(`${APP.baseUrl}/${path}`, {
            method: "POST",
            headers: { "Content-Type": "application/json", Accept: "application/json", "X-CSRF-Token": csrf() },
            body: JSON.stringify(body),
            credentials: "same-origin",
        });
        let data = {};
        try { data = await res.json(); } catch { /* non-JSON error page */ }
        if (!res.ok && !data.message) data.message = "Something went wrong. Please try again.";
        return { ok: res.ok && data.ok !== false, status: res.status, data };
    };

    // ------------------------------------------------------------------ Toast

    let toastTimer;
    function showToast(message, type = "success") {
        const toast = $("#toast-message");
        if (!toast) return;
        $("#toast-text", toast).textContent = message;
        toast.classList.toggle("is-error", type === "error");
        $("i", toast).className = `fas fa-${type === "error" ? "triangle-exclamation" : "circle-check"} me-2`;
        toast.classList.remove("show");
        void toast.offsetWidth; // restart the transition
        toast.classList.add("show");
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toast.classList.remove("show"), 3000);
    }

    // ------------------------------------------------------------------ Cart store

    const Cart = {
        items: [],

        load() {
            try {
                const parsed = JSON.parse(localStorage.getItem(STORAGE_KEY) || "[]");
                this.items = Array.isArray(parsed) ? parsed.filter((i) => i && Number(i.id) > 0 && i.quantity > 0) : [];
            } catch {
                this.items = [];
            }
            localStorage.removeItem("cart"); // legacy key from the first version (items had no id)
        },

        save() {
            try { localStorage.setItem(STORAGE_KEY, JSON.stringify(this.items)); } catch { /* storage full / private mode */ }
            document.dispatchEvent(new CustomEvent("cart:change", { detail: this }));
        },

        find(id) { return this.items.find((i) => i.id === Number(id)); },

        add(product, qty = 1) {
            const existing = this.find(product.id);
            const max = product.stock > 0 ? Math.min(product.stock, 99) : 99;
            if (existing) {
                if (existing.quantity >= max) return false;
                existing.quantity = Math.min(existing.quantity + qty, max);
                existing.stock = product.stock;
            } else {
                this.items.push({ ...product, id: Number(product.id), quantity: Math.min(qty, max) });
            }
            this.save();
            return true;
        },

        setQuantity(id, qty) {
            const item = this.find(id);
            if (!item) return;
            const max = item.stock > 0 ? Math.min(item.stock, 99) : 99;
            if (qty < 1) return this.remove(id);
            item.quantity = Math.min(qty, max);
            this.save();
        },

        remove(id) {
            this.items = this.items.filter((i) => i.id !== Number(id));
            this.save();
        },

        clear() { this.items = []; this.save(); },

        count() { return this.items.reduce((s, i) => s + i.quantity, 0); },
        subtotal() { return this.items.reduce((s, i) => s + i.price * i.quantity, 0); },

        /** Refresh prices / stock / availability from the server. */
        async sync() {
            if (!this.items.length) return null;
            const { ok, data } = await api("api/cart.php", { items: this.items.map(({ id, quantity }) => ({ id, quantity })) });
            if (!ok) return null;
            const byId = new Map(data.products.map((p) => [p.id, p]));
            let changed = false;
            this.items = this.items.flatMap((item) => {
                const p = byId.get(item.id);
                if (!p || p.stock <= 0) { changed = true; return []; }
                const quantity = Math.min(item.quantity, p.stock);
                if (quantity !== item.quantity || p.price !== item.price) changed = true;
                return [{ ...item, name: p.name, price: p.price, image: p.image, stock: p.stock, quantity }];
            });
            if (changed) {
                this.save();
                showToast("Your cart was updated with the latest prices and availability.", "error");
            }
            return data;
        },
    };

    // ------------------------------------------------------------------ Cart drawer UI

    const drawer = $("#cart-sidebar");
    const backdrop = $("#cart-backdrop");
    const cartBtn = $("#cart-btn");

    function openCart() {
        if (!drawer) return;
        drawer.classList.add("open");
        drawer.setAttribute("aria-hidden", "false");
        cartBtn?.setAttribute("aria-expanded", "true");
        backdrop.hidden = false;
        requestAnimationFrame(() => backdrop.classList.add("show"));
        document.body.classList.add("no-scroll");
        drawer.focus();
    }

    function closeCart() {
        if (!drawer?.classList.contains("open")) return;
        drawer.classList.remove("open");
        drawer.setAttribute("aria-hidden", "true");
        cartBtn?.setAttribute("aria-expanded", "false");
        backdrop.classList.remove("show");
        setTimeout(() => (backdrop.hidden = true), 300);
        document.body.classList.remove("no-scroll");
    }

    function renderCart() {
        const count = Cart.count();
        $$("#cart-count").forEach((el) => {
            el.textContent = count;
            el.classList.toggle("is-empty", count === 0);
        });

        const list = $("#cart-list");
        if (!list) return;

        const empty = Cart.items.length === 0;
        $("#cart-empty").hidden = !empty;
        $("#cart-footer").hidden = empty;

        list.innerHTML = Cart.items
            .map(
                (item) => `
            <li class="cart-item" data-id="${item.id}">
                <img src="${escapeHtml(item.image)}" alt="">
                <div class="cart-item-info">
                    <strong>${escapeHtml(item.name)}</strong>
                    <small>${money(item.price)}</small>
                    <div class="qty-control sm">
                        <button type="button" data-action="decrease" aria-label="Decrease quantity">−</button>
                        <span>${item.quantity}</span>
                        <button type="button" data-action="increase" aria-label="Increase quantity" ${item.stock && item.quantity >= item.stock ? "disabled" : ""}>+</button>
                    </div>
                </div>
                <div class="cart-item-end">
                    <span>${money(item.price * item.quantity)}</span>
                    <button type="button" class="remove-btn" data-action="remove" aria-label="Remove ${escapeHtml(item.name)}"><i class="fas fa-trash-can"></i></button>
                </div>
            </li>`
            )
            .join("");

        const subtotal = Cart.subtotal();
        $("#cart-total").textContent = money(subtotal);

        // Free-shipping progress bar
        const box = $("#free-shipping");
        if (box) {
            const threshold = Number(box.dataset.threshold || 0);
            const left = Math.max(0, threshold - subtotal);
            $(".free-shipping-text", box).innerHTML = left > 0
                ? `Add <strong>${money(left)}</strong> for free shipping`
                : `<i class="fas fa-truck-fast me-1"></i> You've unlocked <strong>free shipping</strong>`;
            $(".progress-fill", box).style.width = `${threshold ? Math.min(100, (subtotal / threshold) * 100) : 100}%`;
        }
    }

    // ------------------------------------------------------------------ Events

    cartBtn?.addEventListener("click", () => (drawer.classList.contains("open") ? closeCart() : openCart()));
    $("#close-cart")?.addEventListener("click", closeCart);
    backdrop?.addEventListener("click", closeCart);
    document.addEventListener("keydown", (e) => e.key === "Escape" && closeCart());

    $("#cart-list")?.addEventListener("click", (e) => {
        const btn = e.target.closest("button[data-action]");
        if (!btn) return;
        const id = Number(btn.closest(".cart-item").dataset.id);
        const item = Cart.find(id);
        if (!item) return;
        const action = btn.dataset.action;
        if (action === "increase") Cart.setQuantity(id, item.quantity + 1);
        if (action === "decrease") Cart.setQuantity(id, item.quantity - 1);
        if (action === "remove" || (action === "decrease" && item.quantity <= 1)) {
            if (action === "remove") Cart.remove(id);
            showToast(`${item.name} removed`);
        }
    });

    // Add-to-cart buttons (event delegation so dynamically added cards work too)
    document.addEventListener("click", (e) => {
        const btn = e.target.closest(".add-to-cart");
        if (!btn || btn.disabled) return;
        const qtyInput = btn.dataset.qtyInput ? document.getElementById(btn.dataset.qtyInput) : null;
        const qty = Math.max(1, parseInt(qtyInput?.value || "1", 10));
        const product = {
            id: Number(btn.dataset.id),
            name: btn.dataset.name,
            price: parseFloat(btn.dataset.price),
            image: btn.dataset.image,
            stock: parseInt(btn.dataset.stock || "0", 10),
        };
        if (!product.id) return;

        if (Cart.add(product, qty)) {
            btn.classList.add("added");
            setTimeout(() => btn.classList.remove("added"), 900);
            showToast(`${product.name} added to cart`);
        } else {
            showToast(`No more stock available for ${product.name}`, "error");
        }
    });

    // Quantity steppers on the product page
    $$(".qty-control[data-qty-for]").forEach((ctrl) => {
        const input = $("input", ctrl);
        ctrl.addEventListener("click", (e) => {
            const step = Number(e.target.closest("button")?.dataset.step || 0);
            if (!step) return;
            const max = Number(input.max || 99);
            input.value = Math.min(max, Math.max(1, Number(input.value || 1) + step));
        });
        input.addEventListener("change", () => {
            input.value = Math.min(Number(input.max || 99), Math.max(1, parseInt(input.value, 10) || 1));
        });
    });

    document.addEventListener("cart:change", renderCart);

    // ------------------------------------------------------------------ Navbar & animations

    const nav = $("#mainNav");
    const onScroll = () => nav?.classList.toggle("scrolled", window.scrollY > 40);
    window.addEventListener("scroll", onScroll, { passive: true });
    onScroll();

    // Close the mobile menu after choosing an in-page link
    $$("#navbarContent .nav-link").forEach((link) =>
        link.addEventListener("click", () => {
            const menu = $("#navbarContent");
            if (menu?.classList.contains("show") && window.bootstrap) bootstrap.Collapse.getOrCreateInstance(menu).hide();
        })
    );

    // Reveal-on-scroll
    const revealEls = $$(".reveal");
    if ("IntersectionObserver" in window && !window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
        const io = new IntersectionObserver(
            (entries) => entries.forEach((en) => {
                if (en.isIntersecting) { en.target.classList.add("visible"); io.unobserve(en.target); }
            }),
            { threshold: 0.12 }
        );
        revealEls.forEach((el) => io.observe(el));
    } else {
        revealEls.forEach((el) => el.classList.add("visible"));
    }

    // Auto-dismiss flash messages
    $$(".flash-stack .flash").forEach((el, i) => setTimeout(() => el.classList.add("fade-out"), 5000 + i * 500));

    // ------------------------------------------------------------------ Init

    Cart.load();
    renderCart();
    const ready = Cart.sync();

    // Expose for checkout.js
    window.BvlgariCart = { Cart, api, money, escapeHtml, showToast, closeCart, ready };
})();
