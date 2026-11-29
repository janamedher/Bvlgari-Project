<?php
require __DIR__ . '/../includes/bootstrap.php';
require_admin();

$order = order_find((int) input('id'));
if (!$order) {
    flash('error', 'Order not found.');
    redirect('admin/orders.php');
}

if (is_post()) {
    require_csrf();
    $status = input('status');
    if (order_update_status((int) $order['id'], $status)) {
        flash('success', 'Order status changed to ' . (ORDER_STATUSES[$status] ?? $status) . ($status === 'cancelled' ? ', items returned to stock.' : '.'));
    }
    redirect('admin/order.php?id=' . $order['id']);
}

$customer = $order['user_id'] ? db_one('SELECT username, created_at FROM users WHERE id = ?', [$order['user_id']]) : null;

$pageTitle = 'Order ' . $order['order_number'];
$adminTab  = 'orders';
require __DIR__ . '/_header.php';
?>
<a href="<?= url('admin/orders.php') ?>" class="text-gold small d-inline-block mb-3"><i class="fas fa-arrow-left me-1"></i>All orders</a>

<div class="row g-4">
    <div class="col-xl-8">
        <?php require BASE_PATH . '/partials/order-details.php'; ?>
    </div>
    <div class="col-xl-4">
        <form method="POST" class="card-luxury mt-4 luxe-form">
            <?= csrf_field() ?>
            <h2 class="panel-title">Update status</h2>
            <select name="status" class="form-select mb-3">
                <?php foreach (ORDER_STATUSES as $key => $label): ?>
                    <option value="<?= e($key) ?>" <?= $order['status'] === $key ? 'selected' : '' ?>><?= e($label) ?></option>
                <?php endforeach; ?>
            </select>
            <button class="btn-gold w-100" data-confirm-if="cancelled" data-confirm="Cancel this order and return its items to stock?">Save status</button>
        </form>

        <div class="card-luxury mt-4 small">
            <h2 class="panel-title">Customer</h2>
            <?php if ($customer): ?>
                <p class="mb-1"><i class="fas fa-user text-gold me-2"></i>@<?= e($customer['username']) ?></p>
                <p class="mb-0 text-muted">Registered <?= e(date('d M Y', strtotime($customer['created_at']))) ?></p>
            <?php else: ?>
                <p class="mb-0 text-muted"><i class="fas fa-user-secret me-2"></i>Guest checkout</p>
            <?php endif; ?>
            <hr>
            <a href="mailto:<?= e($order['email']) ?>" class="text-gold d-block mb-1"><i class="fas fa-envelope me-2"></i>Email customer</a>
            <a href="tel:<?= e($order['phone']) ?>" class="text-gold d-block"><i class="fas fa-phone me-2"></i>Call customer</a>
        </div>
    </div>
</div>
<?php require __DIR__ . '/_footer.php'; ?>
