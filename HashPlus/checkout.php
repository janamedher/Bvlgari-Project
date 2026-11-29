<?php
require __DIR__ . '/includes/bootstrap.php';

$user = current_user();
$cities = ['Riyadh', 'Jeddah', 'Makkah', 'Madinah', 'Dammam', 'Khobar', 'Taif', 'Abha', 'Tabuk', 'Other'];

$pageTitle   = 'Checkout';
$pageScripts = ['assets/js/checkout.js'];
require __DIR__ . '/partials/head.php';
require __DIR__ . '/partials/navbar.php';
?>

<main id="main" class="page-top">
    <div class="container section pt-4">
        <header class="mb-4">
            <span class="eyebrow">Secure checkout</span>
            <h1 class="section-title text-start">Checkout</h1>
        </header>

        <div id="checkout-empty" class="empty-state" hidden>
            <i class="fas fa-bag-shopping"></i>
            <p>Your cart is empty.</p>
            <a href="<?= url('shop.php') ?>" class="btn-gold">Continue shopping</a>
        </div>

        <div id="checkout-content" class="row g-4 g-lg-5">
            <div class="col-lg-7">
                <form id="checkout-form" class="card-luxury luxe-form" novalidate>
                    <?php if (!$user): ?>
                        <div class="form-hint mb-4">
                            <i class="fas fa-circle-info me-2"></i>
                            Have an account? <a href="<?= url('login.php?return=checkout.php') ?>">Sign in</a> to track your orders, or continue as a guest.
                        </div>
                    <?php endif; ?>

                    <h2 class="form-section-title">Contact</h2>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="customer_name" class="form-label">Full name</label>
                            <input id="customer_name" name="customer_name" class="form-control" required minlength="3" maxlength="120"
                                autocomplete="name" value="<?= e($user['full_name'] ?? '') ?>">
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-md-6">
                            <label for="customer_phone" class="form-label">Phone</label>
                            <input id="customer_phone" name="customer_phone" type="tel" class="form-control" required
                                placeholder="05XXXXXXXX" autocomplete="tel" value="<?= e($user['phone'] ?? '') ?>">
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-12">
                            <label for="customer_email" class="form-label">Email</label>
                            <input id="customer_email" name="customer_email" type="email" class="form-control" required
                                autocomplete="email" value="<?= e($user['email'] ?? '') ?>">
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>

                    <h2 class="form-section-title mt-4">Delivery</h2>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="customer_city" class="form-label">City</label>
                            <select id="customer_city" name="customer_city" class="form-select" required>
                                <option value="">Choose…</option>
                                <?php foreach ($cities as $city): ?>
                                    <option><?= e($city) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-md-8">
                            <label for="customer_address" class="form-label">Address</label>
                            <input id="customer_address" name="customer_address" class="form-control" required minlength="5" maxlength="255"
                                placeholder="District, street, building" autocomplete="street-address">
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-12">
                            <label for="notes" class="form-label">Order notes <span class="text-muted">(optional)</span></label>
                            <textarea id="notes" name="notes" class="form-control" rows="2" maxlength="500" placeholder="Gift message, delivery instructions…"></textarea>
                        </div>
                    </div>

                    <h2 class="form-section-title mt-4">Payment</h2>
                    <label class="payment-option">
                        <input type="radio" name="payment" value="cod" checked>
                        <span><i class="fas fa-money-bill-wave me-2"></i>Cash on delivery</span>
                        <small>Pay by cash or card when your order arrives.</small>
                    </label>

                    <div id="checkout-errors" class="auth-error mt-4" hidden></div>

                    <button type="submit" id="place-order" class="btn-gold w-100 mt-4">
                        <span class="btn-label">Place order</span>
                        <span class="spinner-border spinner-border-sm ms-2" hidden></span>
                    </button>
                </form>
            </div>

            <div class="col-lg-5">
                <aside class="card-luxury order-summary">
                    <h2 class="form-section-title">Order summary</h2>
                    <ul id="summary-list" class="list-unstyled summary-list">
                        <li class="text-muted small">Loading…</li>
                    </ul>
                    <div class="summary-row"><span>Subtotal</span><span id="sum-subtotal">-</span></div>
                    <div class="summary-row"><span>Shipping</span><span id="sum-shipping">-</span></div>
                    <div class="summary-row total"><span>Total</span><span id="sum-total">-</span></div>
                    <p class="small text-muted mb-0">Prices include VAT (<?= (int) (config('app.vat_rate') * 100) ?>%).</p>
                </aside>
            </div>
        </div>
    </div>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
