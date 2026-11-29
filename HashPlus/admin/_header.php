<?php
defined('BASE_PATH') || exit;
/** Admin layout top. Expects $pageTitle and $adminTab. */
$bodyClass = 'admin-body';
$unread  = (int) db_value('SELECT COUNT(*) FROM messages WHERE is_read = 0');
$pending = (int) db_value("SELECT COUNT(*) FROM orders WHERE status = 'pending'");
$nav = [
    'dashboard' => ['admin/index.php', 'gauge', 'Dashboard', 0],
    'orders'    => ['admin/orders.php', 'receipt', 'Orders', $pending],
    'products'  => ['admin/products.php', 'spray-can-sparkles', 'Products', 0],
    'customers' => ['admin/customers.php', 'users', 'Customers', 0],
    'messages'  => ['admin/messages.php', 'envelope', 'Messages', $unread],
];
require BASE_PATH . '/partials/head.php';
?>
<div class="admin-shell">
    <aside class="admin-sidebar" id="adminSidebar">
        <a href="<?= url('admin/index.php') ?>" class="admin-brand">
            <img src="<?= asset('assets/images/bvlgari-logo.png') ?>" alt="BVLGARI" width="110">
            <span>Admin</span>
        </a>
        <nav class="admin-nav">
            <?php foreach ($nav as $key => [$href, $icon, $label, $badge]): ?>
                <a href="<?= url($href) ?>" class="<?= $adminTab === $key ? 'active' : '' ?>">
                    <i class="fas fa-<?= $icon ?> fa-fw"></i><span><?= $label ?></span>
                    <?php if ($badge): ?><em class="nav-badge"><?= $badge ?></em><?php endif; ?>
                </a>
            <?php endforeach; ?>
        </nav>
        <div class="admin-nav admin-nav-bottom">
            <a href="<?= url('index.php') ?>" target="_blank"><i class="fas fa-store fa-fw"></i><span>View store</span></a>
            <form method="POST" action="<?= url('logout.php') ?>">
                <?= csrf_field() ?>
                <button><i class="fas fa-arrow-right-from-bracket fa-fw"></i><span>Logout</span></button>
            </form>
        </div>
    </aside>

    <div class="admin-main">
        <header class="admin-topbar">
            <button class="icon-btn d-lg-none" onclick="document.getElementById('adminSidebar').classList.toggle('open')" aria-label="Toggle menu">
                <i class="fas fa-bars"></i>
            </button>
            <h1><?= e($pageTitle) ?></h1>
            <span class="ms-auto small text-muted d-none d-sm-inline"><i class="fas fa-user-shield me-1 text-gold"></i><?= e(current_user()['username']) ?></span>
        </header>
        <div class="admin-content">
            <?php require BASE_PATH . '/partials/flash.php'; ?>
