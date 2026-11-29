<?php
require __DIR__ . '/../includes/bootstrap.php';
require_login();

$user   = current_user();
$orders = orders_for_user((int) $user['id']);
$viewing = null;

if (input('order') !== '') {
    $viewing = order_find_by_number(input('order'));
    if (!$viewing || (int) $viewing['user_id'] !== (int) $user['id']) {
        $viewing = null;
        flash('error', 'Order not found.');
    }
}

$pageTitle = 'My orders';
require BASE_PATH . '/partials/head.php';
require BASE_PATH . '/partials/navbar.php';
?>
<main id="main" class="page-top">
    <div class="container section pt-4">
        <?php $tab = 'orders'; require BASE_PATH . '/partials/account-nav.php'; ?>

        <?php if ($viewing): ?>
            <a href="<?= url('account/index.php') ?>" class="text-gold small"><i class="fas fa-arrow-left me-1"></i>All orders</a>
            <?php $order = $viewing; require BASE_PATH . '/partials/order-details.php'; ?>
        <?php elseif (!$orders): ?>
            <div class="empty-state">
                <i class="fas fa-receipt"></i>
                <p>You haven't placed any orders yet.</p>
                <a href="<?= url('shop.php') ?>" class="btn-gold">Start shopping</a>
            </div>
        <?php else: ?>
            <div class="card-luxury p-0 overflow-hidden">
                <div class="table-responsive">
                    <table class="table luxe-table mb-0">
                        <thead>
                            <tr><th>Order</th><th>Date</th><th>Items</th><th>Total</th><th>Status</th><th></th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $o): ?>
                                <tr>
                                    <td class="fw-semibold"><?= e($o['order_number']) ?></td>
                                    <td><?= e(date('d M Y', strtotime($o['created_at']))) ?></td>
                                    <td><?= (int) $o['item_count'] ?></td>
                                    <td><?= money($o['total']) ?></td>
                                    <td><?= status_badge($o['status']) ?></td>
                                    <td class="text-end"><a href="<?= url('account/index.php?order=' . urlencode($o['order_number'])) ?>" class="text-gold">View</a></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </div>
</main>
<?php require BASE_PATH . '/partials/footer.php'; ?>
