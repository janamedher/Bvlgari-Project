<?php
defined('BASE_PATH') || exit;
 /** @var string $tab */ $u = current_user(); ?>
<header class="account-header">
    <div>
        <span class="eyebrow">My account</span>
        <h1 class="section-title text-start mb-1"><?= e($u['full_name'] ?: $u['username']) ?></h1>
        <p class="text-muted mb-0">Member since <?= e(date('F Y', strtotime($u['created_at']))) ?></p>
    </div>
    <nav class="chip-group">
        <a href="<?= url('account/index.php') ?>" class="chip<?= $tab === 'orders' ? ' active' : '' ?>"><i class="fas fa-receipt me-1"></i> Orders</a>
        <a href="<?= url('account/profile.php') ?>" class="chip<?= $tab === 'profile' ? ' active' : '' ?>"><i class="fas fa-user me-1"></i> Profile</a>
    </nav>
</header>
