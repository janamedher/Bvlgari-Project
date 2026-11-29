<?php
require __DIR__ . '/includes/bootstrap.php';

$order = order_find_by_number(input('order'));

// Only the person who placed the order (this session or the owning account) - or an admin - may view it.
$allowed = $order && (
    in_array($order['order_number'], $_SESSION['placed_orders'] ?? [], true)
    || ($order['user_id'] && (int) $order['user_id'] === (int) (current_user()['id'] ?? 0))
    || is_admin()
);

if (!$allowed) {
    http_response_code(404);
    $message = 'We could not find that order.';
    require __DIR__ . '/partials/error.php';
    exit;
}

$pageTitle = 'Order confirmed';
require __DIR__ . '/partials/head.php';
require __DIR__ . '/partials/navbar.php';
?>

<main id="main" class="page-top">
    <div class="container section pt-4" style="max-width: 760px;">
        <div class="card-luxury text-center success-card">
            <div class="success-icon"><i class="fas fa-check"></i></div>
            <span class="eyebrow">Grazie!</span>
            <h1 class="section-title">Your order is confirmed</h1>
            <p class="text-muted">
                Order <strong class="text-gold"><?= e($order['order_number']) ?></strong> has been received.
                A confirmation will be sent to <?= e($order['email']) ?>.
            </p>
        </div>

        <?php require __DIR__ . '/partials/order-details.php'; ?>

        <div class="d-flex flex-wrap gap-3 justify-content-center mt-4">
            <a href="<?= url('shop.php') ?>" class="btn-gold">Continue shopping</a>
            <?php if (is_logged_in()): ?>
                <a href="<?= url('account/index.php') ?>" class="btn-outline-gold">View my orders</a>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
