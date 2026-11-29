<?php
/**
 * Authentication & authorization helpers.
 */

function current_user(): ?array
{
    static $user = false;
    if ($user !== false) {
        return $user;
    }
    $id = $_SESSION['user_id'] ?? null;
    $user = $id ? db_one('SELECT id, username, email, full_name, phone, role, created_at FROM users WHERE id = ?', [$id]) : null;
    if ($id && !$user) {           // account was deleted
        unset($_SESSION['user_id']);
    }
    return $user;
}

function is_logged_in(): bool
{
    return current_user() !== null;
}

function is_admin(): bool
{
    return (current_user()['role'] ?? '') === 'admin';
}

function login_user(array $user): void
{
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int) $user['id'];
    unset($_SESSION['_login_attempts']);
}

function logout_user(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}

function require_login(): void
{
    if (!is_logged_in()) {
        flash('info', 'Please sign in to continue.');
        $return = ltrim(str_replace(base_url(), '', $_SERVER['REQUEST_URI'] ?? ''), '/');
        redirect('login.php?return=' . urlencode($return));
    }
}

function require_admin(): void
{
    require_login();
    if (!is_admin()) {
        http_response_code(403);
        $message = 'You do not have permission to view this page.';
        require BASE_PATH . '/partials/error.php';
        exit;
    }
}

/**
 * Simple brute-force protection: 5 failed attempts → 5 minute lock (per session).
 * Returns the number of seconds left on the lock, or 0.
 */
function login_lock_seconds(): int
{
    $a = $_SESSION['_login_attempts'] ?? ['count' => 0, 'until' => 0];
    return max(0, ($a['until'] ?? 0) - time());
}

function register_failed_login(): void
{
    $a = $_SESSION['_login_attempts'] ?? ['count' => 0, 'until' => 0];
    $a['count']++;
    if ($a['count'] >= 5) {
        $a = ['count' => 0, 'until' => time() + 300];
    }
    $_SESSION['_login_attempts'] = $a;
}

/**
 * Attempt to sign in with a username OR email.
 */
function attempt_login(string $identifier, string $password): ?array
{
    $user = db_one('SELECT * FROM users WHERE username = ? OR email = ? LIMIT 1', [$identifier, strtolower($identifier)]);
    if (!$user || !password_verify($password, $user['password'])) {
        return null;
    }
    if (password_needs_rehash($user['password'], PASSWORD_DEFAULT)) {
        db_query('UPDATE users SET password = ? WHERE id = ?', [password_hash($password, PASSWORD_DEFAULT), $user['id']]);
    }
    return $user;
}
