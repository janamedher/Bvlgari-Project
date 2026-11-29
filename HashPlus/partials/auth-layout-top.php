<?php
defined('BASE_PATH') || exit;
/** Shared top of login/register. Expects $pageTitle and $authTitle. */
$bodyClass = 'auth-page';
require BASE_PATH . '/partials/head.php';
?>
<main id="main" class="auth-card">
    <a href="<?= url('index.php') ?>" class="auth-logo"><img src="<?= asset('assets/images/bvlgari-logo.png') ?>" alt="BVLGARI" width="130"></a>
    <h1 class="auth-title"><?= e($authTitle) ?></h1>
    <?php require BASE_PATH . '/partials/flash.php'; ?>
    <?php if (!empty($errors)): ?>
        <div class="auth-error" role="alert">
            <?php foreach ($errors as $error): ?>
                <p><?= e($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
