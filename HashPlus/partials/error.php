<?php
defined('BASE_PATH') || exit;
/** Generic error page. Expects optional $message. */
$code = http_response_code() ?: 500;
$titles = [403 => 'Access denied', 404 => 'Page not found', 500 => 'Something went wrong'];
$pageTitle = $titles[$code] ?? 'Error';
$bodyClass = 'auth-page';
require BASE_PATH . '/partials/head.php';
?>
<main id="main" class="auth-card text-center">
    <img src="<?= asset('assets/images/bvlgari-logo.png') ?>" alt="BVLGARI" width="130" class="mb-4">
    <p class="error-code"><?= (int) $code ?></p>
    <h1 class="auth-title"><?= e($pageTitle) ?></h1>
    <p class="text-muted"><?= e($message ?? 'The page you are looking for could not be shown.') ?></p>
    <a href="<?= url('index.php') ?>" class="btn-gold mt-3">Back to home</a>
</main>
</body>

</html>
