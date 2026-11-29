<?php
defined('BASE_PATH') || exit;
 $freeShipping = (float) config('app.free_shipping_threshold'); ?>
<footer class="footer">
    <div class="container">
        <div class="row gy-4">
            <div class="col-lg-4">
                <img src="<?= asset('assets/images/bvlgari-logo.png') ?>" alt="BVLGARI" width="150" class="mb-3">
                <p>Luxury begins here. Roman heritage and Italian craftsmanship, delivered across the Kingdom.</p>
                <p class="mb-2"><i class="fas fa-location-dot me-2 text-gold"></i>Riyadh, Saudi Arabia</p>
                <p><i class="fas fa-envelope me-2 text-gold"></i><a href="mailto:support@bvlgari.sa">support@bvlgari.sa</a></p>
            </div>

            <div class="col-6 col-lg-2">
                <h4>Customer Care</h4>
                <ul class="list-unstyled footer-links">
                    <li><a href="<?= url('contact.php') ?>">Help Center</a></li>
                    <li><a href="<?= url('page.php?p=shipping') ?>">Shipping &amp; Returns</a></li>
                    <li><a href="<?= url('page.php?p=privacy') ?>">Privacy Policy</a></li>
                    <li><a href="<?= url('page.php?p=terms') ?>">Terms of Service</a></li>
                </ul>
            </div>

            <div class="col-6 col-lg-2">
                <h4>Discover</h4>
                <ul class="list-unstyled footer-links">
                    <li><a href="<?= url('index.php') ?>">Home</a></li>
                    <li><a href="<?= url('shop.php') ?>">Shop</a></li>
                    <li><a href="<?= url('index.php#our-heritage') ?>">Our Heritage</a></li>
                    <li><a href="<?= url('contact.php') ?>">Contact Us</a></li>
                </ul>
            </div>

            <div class="col-lg-4">
                <h4>Follow Us</h4>
                <div class="social-icons">
                    <a href="https://www.instagram.com/bvlgari/" target="_blank" rel="noopener" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="https://www.youtube.com/Bulgari" target="_blank" rel="noopener" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                    <a href="https://www.pinterest.com/bulgari/" target="_blank" rel="noopener" aria-label="Pinterest"><i class="fab fa-pinterest"></i></a>
                </div>

                <h4 class="mt-4">Payment Methods</h4>
                <div class="payment-icons">
                    <i class="fab fa-cc-visa" title="Visa"></i>
                    <i class="fab fa-cc-mastercard" title="Mastercard"></i>
                    <i class="fab fa-cc-apple-pay" title="Apple Pay"></i>
                    <i class="fas fa-money-bill-wave" title="Cash on delivery"></i>
                </div>
            </div>
        </div>

        <hr>
        <div class="text-center">
            <small>© <?= date('Y') ?> Bvlgari Perfumes. All Rights Reserved. · Academic demo project.</small>
        </div>
    </div>
</footer>

<!-- Cart drawer -->
<div id="cart-backdrop" class="cart-backdrop" hidden></div>
<aside id="cart-sidebar" class="cart-sidebar" aria-label="Shopping cart" aria-hidden="true" tabindex="-1">
    <div class="cart-header">
        <h4>Your Cart</h4>
        <button id="close-cart" class="icon-btn" aria-label="Close cart"><i class="fas fa-xmark"></i></button>
    </div>

    <div id="cart-empty" class="cart-empty">
        <i class="fas fa-bag-shopping"></i>
        <p>Your cart is empty.</p>
        <a href="<?= url('shop.php') ?>" class="btn-gold btn-sm">Discover the collection</a>
    </div>

    <ul id="cart-list" class="cart-list list-unstyled"></ul>

    <div id="cart-footer" class="cart-footer">
        <div id="free-shipping" class="free-shipping" data-threshold="<?= e($freeShipping) ?>">
            <span class="free-shipping-text"></span>
            <div class="progress-track"><div class="progress-fill"></div></div>
        </div>
        <div class="summary-row"><span>Subtotal</span><span id="cart-total">0.00 <?= e(config('app.currency')) ?></span></div>
        <p class="small text-muted mb-3">Shipping & VAT calculated at checkout.</p>
        <a href="<?= url('checkout.php') ?>" class="btn-gold w-100">Checkout <i class="fas fa-arrow-right ms-2"></i></a>
    </div>
</aside>

<div id="toast-message" class="toast-message" role="status" aria-live="polite">
    <i class="fas fa-circle-check me-2"></i><span id="toast-text"></span>
</div>

<script>
    window.APP = {
        baseUrl: <?= json_encode(base_url()) ?>,
        currency: <?= json_encode(config('app.currency')) ?>,
        shippingFee: <?= json_encode((float) config('app.shipping_fee')) ?>,
        freeShippingThreshold: <?= json_encode($freeShipping) ?>
    };
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= asset('assets/js/app.js') ?>"></script>
<?php foreach ($pageScripts ?? [] as $script): ?>
    <script src="<?= asset($script) ?>"></script>
<?php endforeach; ?>
</body>

</html>
