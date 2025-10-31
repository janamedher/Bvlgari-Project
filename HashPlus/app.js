document.addEventListener("DOMContentLoaded", () => {
    const cartBtn = document.getElementById("cart-btn");
    const cartSidebar = document.getElementById("cart-sidebar");
    const closeCart = document.getElementById("close-cart");
    const cartList = document.getElementById("cart-list");
    const cartTotal = document.getElementById("cart-total");
    const cartCount = document.getElementById("cart-count");
    const checkoutForm = document.getElementById("checkoutForm");
    const paymentMessage = document.getElementById("payment-message");

    let cart = JSON.parse(localStorage.getItem("cart") || "[]");

    function showToast(message) {
        const toastMessage = document.getElementById('toast-message');
        const toastText = document.getElementById('toast-text');

        if (toastMessage && toastText) {
            toastText.textContent = message;

            toastMessage.classList.remove('show');
            setTimeout(() => {
                toastMessage.classList.add('show');
            }, 0);

            setTimeout(() => {
                toastMessage.classList.remove('show');
            }, 3000);
        }
    }



    function updateCartUI() {
        cartList.innerHTML = "";
        let total = 0;

        cart.forEach((item, index) => {
            const itemTotal = item.price * item.quantity;
            total += itemTotal;

            const li = document.createElement("li");
            li.className = "d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom border-secondary-subtle";
            li.innerHTML = `
                <div class="d-flex align-items-start gap-2">
                    <img src="${item.image}" alt="${item.name}" style="width:45px; height:45px; object-fit:cover; border-radius:4px; border: 1px solid rgba(255,255,255,0.1);">
                    <div>
                        <strong>${item.name}</strong><br>
                        <small>${item.price.toFixed(2)} SAR × ${item.quantity}</small>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-sm btn-outline-light qty-btn p-0 px-2" data-action="decrease" data-index="${index}">−</button>
                    <span class="text-white">${item.quantity}</span>
                    <button class="btn btn-sm btn-outline-light qty-btn p-0 px-2" data-action="increase" data-index="${index}">+</button>
                    <button class="btn btn-sm btn-danger remove-btn ms-2 p-0 px-2" data-index="${index}" title="Remove Item"><i class="fas fa-trash-alt fa-sm"></i></button>
                </div>
            `;
            cartList.appendChild(li);
        });

        cartTotal.textContent = total.toFixed(2) + " SAR";
        cartCount.textContent = cart.reduce((sum, item) => sum + item.quantity, 0);
        localStorage.setItem("cart", JSON.stringify(cart));
        return total;
    }

    function showPaymentMessage() {
        paymentMessage.classList.add('show');
        setTimeout(() => {
            paymentMessage.classList.remove('show');
        }, 4000);
    }



    cartBtn.addEventListener('click', (e) => {
        e.preventDefault();
        cartSidebar.classList.toggle("open");
    });

    closeCart.addEventListener('click', () => {
        cartSidebar.classList.remove("open");
    });

    document.addEventListener('click', (e) => {
        if (cartSidebar.classList.contains('open')) {
            const isCartButton = e.target === cartBtn || cartBtn.contains(e.target);
            const isInsideSidebar = cartSidebar.contains(e.target);

            if (!isCartButton && !isInsideSidebar) {
                cartSidebar.classList.remove('open');
            }
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === "Escape" && cartSidebar.classList.contains('open')) {
            cartSidebar.classList.remove('open');
        }
    });

    document.querySelectorAll(".add-to-cart").forEach((btn) => {
        btn.addEventListener("click", () => {
            const item = {
                name: btn.dataset.name,
                price: parseFloat(btn.dataset.price),
                image: btn.dataset.image,
                quantity: 1
            };

            const existing = cart.find(p => p.name === item.name);
            if (existing) {
                existing.quantity += 1;
            } else {
                cart.push(item);
            }

            updateCartUI();
            showToast(`${item.name} added to cart`);
        });
    });

    cartList.addEventListener("click", (e) => {
        const targetBtn = e.target.closest(".qty-btn, .remove-btn");
        if (!targetBtn) return;

        const index = parseInt(targetBtn.dataset.index);
        const item = cart[index];
        const initialQuantity = item ? item.quantity : 0;
        let toastMessage = null;

        if (targetBtn.classList.contains("qty-btn")) {
            const action = targetBtn.dataset.action;

            if (action === "increase") {
                item.quantity += 1;
            } else if (action === "decrease") {
                item.quantity -= 1;

                if (item.quantity < 1) {
                    toastMessage = `${item.name} removed.`;
                    cart.splice(index, 1);
                    updateCartUI();
                    showToast(toastMessage);
                    return;
                }
            }
        } else if (targetBtn.classList.contains("remove-btn")) {
            toastMessage = `${item.name} removed.`;
            cart.splice(index, 1);
        }

        updateCartUI();

        if (toastMessage) {
            showToast(toastMessage);
        }
    });

    checkoutForm.addEventListener("submit", (e) => {
        e.preventDefault();

        if (cart.length === 0) {
            alert("Your cart is empty!");
            return;
        }

        const total = updateCartUI();

        const formData = new FormData(checkoutForm);
        formData.append("total", total);
        formData.append("items", JSON.stringify(cart));

        fetch("checkout_process.php", {
            method: "POST",
            body: formData,
        })
            .then((res) => {
                if (!res.ok) {
                    throw new Error("Server response was not OK");
                }
                return res.json();
            })
            .then((data) => {
                if (data.status === "success") {
                    cart = [];
                    localStorage.removeItem("cart");
                    updateCartUI();
                    checkoutForm.reset();
                    cartSidebar.classList.remove("open");
                    showPaymentMessage();
                } else {
                    alert("Order failed: " + data.message);
                }
            })
            .catch((error) => {
                console.error('Checkout error:', error);
                alert("Network error. Please try again. " + error.message);
            });
    });

    updateCartUI();
});