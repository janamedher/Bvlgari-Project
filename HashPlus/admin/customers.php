<?php
require __DIR__ . '/../includes/bootstrap.php';
require_admin();

$customers = db_all(
    "SELECT u.id, u.username, u.full_name, u.email, u.phone, u.role, u.created_at,
            COUNT(o.id) AS orders_count,
            COALESCE(SUM(CASE WHEN o.status <> 'cancelled' THEN o.total ELSE 0 END), 0) AS spent
     FROM users u LEFT JOIN orders o ON o.user_id = u.id
     GROUP BY u.id, u.username, u.full_name, u.email, u.phone, u.role, u.created_at
     ORDER BY u.created_at DESC"
);

$pageTitle = 'Customers';
$adminTab  = 'customers';
require __DIR__ . '/_header.php';
?>
<div class="card-luxury p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table luxe-table mb-0 align-middle">
            <thead><tr><th>Customer</th><th>Email</th><th>Phone</th><th>Orders</th><th>Total spent</th><th>Joined</th></tr></thead>
            <tbody>
                <?php foreach ($customers as $c): ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <span class="avatar"><?= e(strtoupper(mb_substr($c['username'], 0, 1))) ?></span>
                                <div>
                                    <div class="fw-semibold"><?= e($c['full_name'] ?: $c['username']) ?></div>
                                    <small class="text-muted">@<?= e($c['username']) ?><?= $c['role'] === 'admin' ? ' · admin' : '' ?></small>
                                </div>
                            </div>
                        </td>
                        <td><a href="mailto:<?= e($c['email']) ?>" class="text-gold"><?= e($c['email']) ?></a></td>
                        <td><?= e($c['phone'] ?: '-') ?></td>
                        <td><?= (int) $c['orders_count'] ?></td>
                        <td><?= money($c['spent']) ?></td>
                        <td><?= e(date('d M Y', strtotime($c['created_at']))) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require __DIR__ . '/_footer.php'; ?>
