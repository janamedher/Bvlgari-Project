<?php
require __DIR__ . '/../includes/bootstrap.php';
require_admin();

$status = input('status');
$q      = input('q');
$orders = order_list($status ?: null, $q);

$counts = [];
foreach (db_all('SELECT status, COUNT(*) AS n FROM orders GROUP BY status') as $row) {
    $counts[$row['status']] = (int) $row['n'];
}

$pageTitle = 'Orders';
$adminTab  = 'orders';
require __DIR__ . '/_header.php';
?>
<div class="admin-toolbar">
    <div class="chip-group">
        <a href="<?= url('admin/orders.php' . ($q ? '?q=' . urlencode($q) : '')) ?>" class="chip<?= !$status ? ' active' : '' ?>">All <em><?= array_sum($counts) ?></em></a>
        <?php foreach (ORDER_STATUSES as $key => $label): ?>
            <a href="<?= url('admin/orders.php?' . http_build_query(array_filter(['status' => $key, 'q' => $q]))) ?>" class="chip<?= $status === $key ? ' active' : '' ?>">
                <?= e($label) ?> <em><?= $counts[$key] ?? 0 ?></em></a>
        <?php endforeach; ?>
    </div>
    <form method="GET" class="admin-search">
        <?php if ($status): ?><input type="hidden" name="status" value="<?= e($status) ?>"><?php endif; ?>
        <i class="fas fa-magnifying-glass"></i>
        <input type="search" name="q" value="<?= e($q) ?>" placeholder="Order #, name, email, phone…">
    </form>
</div>

<div class="card-luxury p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table luxe-table mb-0 align-middle">
            <thead><tr><th>Order</th><th>Customer</th><th>City</th><th>Items</th><th>Total</th><th>Date</th><th>Status</th></tr></thead>
            <tbody>
                <?php foreach ($orders as $o): ?>
                    <tr class="row-link" data-href="<?= url('admin/order.php?id=' . $o['id']) ?>">
                        <td class="fw-semibold"><a href="<?= url('admin/order.php?id=' . $o['id']) ?>"><?= e($o['order_number']) ?></a></td>
                        <td><?= e($o['customer_name']) ?><small class="d-block text-muted"><?= e($o['phone']) ?></small></td>
                        <td><?= e($o['city']) ?></td>
                        <td><?= (int) $o['item_count'] ?></td>
                        <td><?= money($o['total']) ?></td>
                        <td><?= e(date('d M Y, H:i', strtotime($o['created_at']))) ?></td>
                        <td><?= status_badge($o['status']) ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$orders): ?>
                    <tr><td colspan="7" class="text-center text-muted py-5">No orders found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require __DIR__ . '/_footer.php'; ?>
