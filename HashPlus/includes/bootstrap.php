<?php
/**
 * Loaded at the top of every page / endpoint.
 * Sets up config, error handling, a hardened session, and the helper functions.
 */

declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));

$GLOBALS['__config'] = require BASE_PATH . '/config/config.php';

function config(string $key, $default = null)
{
    $value = $GLOBALS['__config'];
    foreach (explode('.', $key) as $part) {
        if (!is_array($value) || !array_key_exists($part, $value)) {
            return $default;
        }
        $value = $value[$part];
    }
    return $value;
}

date_default_timezone_set(config('app.timezone'));

// --- Errors: show details only in debug mode, never leak DB errors to visitors.
error_reporting(E_ALL);
ini_set('display_errors', config('app.debug') ? '1' : '0');
ini_set('log_errors', '1');

require BASE_PATH . '/includes/db.php';
require BASE_PATH . '/includes/helpers.php';
require BASE_PATH . '/includes/auth.php';
require BASE_PATH . '/includes/products.php';
require BASE_PATH . '/includes/orders.php';

set_exception_handler(static function (Throwable $e): void {
    error_log((string) $e);
    if (!headers_sent()) {
        http_response_code(500);
    }
    if (is_json_request()) {
        if (!headers_sent()) {
            header('Content-Type: application/json; charset=utf-8');
        }
        echo json_encode(['ok' => false, 'message' => config('app.debug') ? $e->getMessage() : 'Something went wrong. Please try again.']);
        return;
    }
    $message = config('app.debug') ? $e->getMessage() : null;
    require BASE_PATH . '/partials/error.php';
});

// --- Session hardening.
if (session_status() !== PHP_SESSION_ACTIVE && PHP_SAPI !== 'cli') {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    ini_set('session.use_strict_mode', '1');
    session_start();
}

// --- Basic security headers.
if (!headers_sent() && PHP_SAPI !== 'cli') {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
}
