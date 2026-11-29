<?php
defined('BASE_PATH') || exit;
$user    = current_user();
$keyword = $keyword ?? '';
$page    = current_page();
$active  = fn(string ...$pages) => in_array($page, $pages, true) ? ' active" aria-current="page' : '';
?>
<nav class="navbar navbar-expand-lg fixed-top blur-navbar" id="mainNav">
    <div class="container-fluid px-3 px-lg-4">
        <a class="navbar-brand" href="<?= url('index.php') ?>">
            <img src="<?= asset('assets/images/bvlgari-logo.png') ?>" alt="BVLGARI" width="120" class="navbar-logo">
        </a>

        <div class="d-flex align-items-center gap-3 order-lg-last">
            <button type="button" id="cart-btn" class="icon-btn position-relative" aria-label="Open cart" aria-controls="cart-sidebar" aria-expanded="false">
                <i class="fas fa-bag-shopping"></i>
                <span id="cart-count" class="cart-badge" aria-live="polite">0</span>
            </button>

            <?php if ($user): ?>
                <div class="dropdown">
                    <button class="icon-btn dropdown-toggle user-toggle" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Account menu">
                        <span class="avatar"><?= e(strtoupper(mb_substr($user['username'], 0, 1))) ?></span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark luxe-dropdown">
                        <li><h6 class="dropdown-header">Hello, <?= e($user['full_name'] ?: $user['username']) ?></h6></li>
                        <li><a class="dropdown-item" href="<?= url('account/index.php') ?>"><i class="fas fa-receipt fa-fw me-2"></i>My orders</a></li>
                        <li><a class="dropdown-item" href="<?= url('account/profile.php') ?>"><i class="fas fa-user fa-fw me-2"></i>Profile</a></li>
                        <?php if (is_admin()): ?>
                            <li><a class="dropdown-item" href="<?= url('admin/index.php') ?>"><i class="fas fa-gauge fa-fw me-2"></i>Admin dashboard</a></li>
                        <?php endif; ?>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="<?= url('logout.php') ?>">
                                <?= csrf_field() ?>
                                <button class="dropdown-item"><i class="fas fa-arrow-right-from-bracket fa-fw me-2"></i>Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            <?php else: ?>
                <a href="<?= url('login.php') ?>" class="btn btn-sm btn-outline-gold rounded-pill px-3 d-none d-sm-inline-block">Login</a>
            <?php endif; ?>

            <button class="navbar-toggler icon-btn border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent"
                aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
                <i class="fas fa-bars"></i>
            </button>
        </div>

        <div class="collapse navbar-collapse" id="navbarContent">
            <ul class="navbar-nav mx-lg-auto mb-2 mb-lg-0 gap-lg-3">
                <li class="nav-item"><a class="nav-link<?= $active('index.php') ?>" href="<?= url('index.php') ?>">Home</a></li>
                <li class="nav-item"><a class="nav-link<?= $active('shop.php', 'product.php') ?>" href="<?= url('shop.php') ?>">Shop</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= url('index.php#our-heritage') ?>">Our Heritage</a></li>
                <li class="nav-item"><a class="nav-link<?= $active('contact.php') ?>" href="<?= url('contact.php') ?>">Contact</a></li>
                <?php if (!$user): ?>
                    <li class="nav-item d-sm-none"><a class="nav-link" href="<?= url('login.php') ?>">Login</a></li>
                <?php endif; ?>
            </ul>

            <form class="nav-search" method="GET" action="<?= url('shop.php') ?>" role="search">
                <i class="fas fa-magnifying-glass"></i>
                <input type="search" name="q" placeholder="Search perfumes…" value="<?= e($keyword) ?>" aria-label="Search perfumes">
            </form>
        </div>
    </div>
</nav>
<div class="flash-stack"><?php require BASE_PATH . '/partials/flash.php'; ?></div>
