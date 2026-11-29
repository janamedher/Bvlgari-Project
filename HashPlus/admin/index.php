<?php
require __DIR__ . '/../includes/bootstrap.php';
require_admin();

$s = dashboard_stats();

$pageTitle = 'Dashboard';
$adminTab  = 'dashboard';
require __DIR__ . '/_header.php';
?>
<div class="stat-grid">
    <div class="stat-card"><i class="fas fa-coins"></i><span>Revenue</span><strong><?= money($s['revenue']) ?></strong></div>
    <a class="stat-card" href="<?= url('admin/orders.php') ?>"><i class="fas fa-receipt"></i><span>Orders</span><strong><?= $s['orders'] ?></strong>
        <?php if ($s['pending']): ?><small class="text-gold"><?= $s['pending'] ?> pending</small><?php endif; ?></a>
    <a class="stat-card" href="<?= url('admin/customers.php') ?>"><i class="fas fa-users"></i><span>Customers</span><strong><?= $s['customers'] ?></strong></a>
    <a class="stat-card" href="<?= url('admin/messages.php') ?>"><i class="fas fa-envelope"></i><span>Unread messages</span><strong><?= $s['unread'] ?></strong></a>
</div>

<div class="row g-4 mt-1">
    <div class="col-xl-8">
        <div class="card-luxury p-0 overflow-hidden h-100">
            <div class="panel-head"><h2>Recent orders</h2><a href="<?= url('admin/orders.php') ?>" class="text-gold small">View all</a></div>
            <?php if ($s['recent']): ?>
                <div class="table-responsive">
                    <table class="table luxe-table mb-0">
                        <thead><tr><th>Order</th><th>Customer</th><th>Date</th><th>Total</th><th>Status</th></tr></thead>
                        <tbody>
                            <?php foreach ($s['recent'] as $o): ?>
                                <tr class="row-link" data-href="<?= url('admin/order.php?id=' . $o['id']) ?>">
                                    <td class="fw-semibold"><?= e($o['order_number']) ?></td>
                                    <td><?= e($o['customer_name']) ?></td>
                                    <td><?= e(date('d M, H:i', strtotime($o['created_at']))) ?></td>
                                    <td><?= money($o['total']) ?></td>
                                    <td><?= status_badge($o['status']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="text-muted p-4 mb-0">No orders yet.</p>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-xl-4 d-flex flex-column gap-4">
        <div class="card-luxury">
            <h2 class="panel-title">Best sellers</h2>
            <?php if ($s['top']): ?>
                <?php $max = max(array_column($s['top'], 'qty')); ?>
                <ul class="list-unstyled bar-list mb-0">
                    <?php foreach ($s['top'] as $t): ?>
                        <li>
                            <div class="d-flex justify-content-between small"><span><?= e($t['product_name']) ?></span><span><?= (int) $t['qty'] ?> sold</span></div>
                            <div class="progress-track"><div class="progress-fill" style="width: <?= round($t['qty'] / $max * 100) ?>%"></div></div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p class="text-muted small mb-0">Sales will appear here.</p>
            <?php endif; ?>
        </div>

        <div class="card-luxury">
            <h2 class="panel-title">Low stock</h2>
            <?php if ($s['low_stock']): ?>
                <ul class="list-unstyled mb-0 low-stock">
                    <?php foreach ($s['low_stock'] as $p): ?>
                        <li>
                            <a href="<?= url('admin/product-form.php?id=' . $p['id']) ?>"><?= e($p['name']) ?></a>
                            <span class="status-badge <?= $p['stock'] == 0 ? 'status-cancelled' : 'status-pending' ?>"><?= (int) $p['stock'] ?> left</span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p class="text-muted small mb-0"><i class="fas fa-check text-gold me-1"></i>All products are well stocked.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php require __DIR__ . '/_footer.php'; ?>
