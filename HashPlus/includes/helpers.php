<?php
/**
 * Small, framework-free helpers used across the app.
 */

// ---------------------------------------------------------------- Output

/** Escape for HTML output. */
function e($value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function money($amount): string
{
    return number_format((float) $amount, 2) . ' ' . config('app.currency');
}

// ---------------------------------------------------------------- URLs

/**
 * Public base path of the app (works in a sub-folder like /HashPlus and from /admin pages).
 */
function base_url(): string
{
    static $base = null;
    if ($base !== null) {
        return $base;
    }
    if (PHP_SAPI === 'cli') {
        return $base = '';
    }
    $script = str_replace('\\', '/', realpath($_SERVER['SCRIPT_FILENAME'] ?? '') ?: '');
    $root   = str_replace('\\', '/', BASE_PATH);
    $rel    = ltrim(substr($script, strlen($root)), '/');      // e.g. admin/products.php
    $depth  = substr_count($rel, '/');
    $dir    = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
    for ($i = 0; $i < $depth; $i++) {
        $dir = dirname($dir);
    }
    return $base = rtrim($dir, '/');
}

function url(string $path = ''): string
{
    return base_url() . '/' . ltrim($path, '/');
}

/** URL for a file in the project, with a cache-busting version. */
function asset(string $path): string
{
    $file = BASE_PATH . '/' . ltrim($path, '/');
    $v = is_file($file) ? '?v=' . filemtime($file) : '';
    return url(implode('/', array_map('rawurlencode', explode('/', ltrim($path, '/'))))) . $v;
}

/** Image path stored in the DB → public URL. Full URLs are returned unchanged. */
function image_url(?string $path): string
{
    if (!$path) {
        return asset('assets/images/placeholder.svg');
    }
    if (preg_match('#^https?://#i', $path)) {
        return $path;
    }
    return asset($path);
}

function redirect(string $path): never
{
    header('Location: ' . (preg_match('#^https?://#', $path) ? $path : url($path)));
    exit;
}

/** Only allow redirects back into this site (prevents open redirects). */
function safe_return_path(?string $path, string $fallback = 'index.php'): string
{
    if (!$path || !preg_match('#^[a-zA-Z0-9_\-/]+\.php(\?[^\s]*)?$#', $path) || str_contains($path, '..')) {
        return $fallback;
    }
    return $path;
}

function current_page(): string
{
    return basename($_SERVER['SCRIPT_NAME'] ?? '');
}

// ---------------------------------------------------------------- Requests

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function is_json_request(): bool
{
    return str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')
        || str_contains($_SERVER['CONTENT_TYPE'] ?? '', 'application/json')
        || str_contains($_SERVER['SCRIPT_NAME'] ?? '', '/api/');
}

function input(string $key, string $default = ''): string
{
    $v = $_POST[$key] ?? $_GET[$key] ?? $default;
    return is_string($v) ? trim($v) : $default;
}

function json_body(): array
{
    $data = json_decode(file_get_contents('php://input') ?: '', true);
    return is_array($data) ? $data : [];
}

function json_response(array $data, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

// ---------------------------------------------------------------- CSRF

function csrf_token(): string
{
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function csrf_valid(?string $token = null): bool
{
    $token ??= $_POST['_csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    return is_string($token) && $token !== '' && hash_equals(csrf_token(), $token);
}

/** Abort the request if the CSRF token is missing or wrong. */
function require_csrf(): void
{
    if (csrf_valid()) {
        return;
    }
    if (is_json_request()) {
        json_response(['ok' => false, 'message' => 'Your session expired. Please refresh the page.'], 419);
    }
    flash('error', 'Your session expired. Please try again.');
    redirect(safe_return_path(ltrim(str_replace(base_url(), '', $_SERVER['REQUEST_URI'] ?? ''), '/')));
}

// ---------------------------------------------------------------- Flash messages

function flash(string $type, string $message): void
{
    $_SESSION['_flash'][] = ['type' => $type, 'message' => $message];
}

function flashes(): array
{
    $items = $_SESSION['_flash'] ?? [];
    unset($_SESSION['_flash']);
    return $items;
}

// ---------------------------------------------------------------- Misc

function slugify(string $text): string
{
    $ascii = function_exists('iconv') ? @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text) : false;
    $text = strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $ascii ?: $text) ?? '', '-'));
    return $text !== '' ? $text : 'item-' . bin2hex(random_bytes(3));
}

function str_limit(string $text, int $limit = 110): string
{
    return mb_strlen($text) > $limit ? rtrim(mb_substr($text, 0, $limit)) . '…' : $text;
}

/** Very small validator: returns an array of error messages keyed by field. */
function validate(array $data, array $rules): array
{
    $errors = [];
    foreach ($rules as $field => $fieldRules) {
        $value = trim((string) ($data[$field] ?? ''));
        foreach ($fieldRules as $rule) {
            [$name, $arg] = array_pad(explode(':', $rule, 2), 2, null);
            $label = ucfirst(str_replace('_', ' ', $field));
            $error = match ($name) {
                'required' => $value === '' ? "$label is required." : null,
                'min'      => $value !== '' && mb_strlen($value) < (int) $arg ? "$label must be at least $arg characters." : null,
                'max'      => mb_strlen($value) > (int) $arg ? "$label must be at most $arg characters." : null,
                'email'    => $value !== '' && !filter_var($value, FILTER_VALIDATE_EMAIL) ? 'Please enter a valid email address.' : null,
                'phone'    => $value !== '' && !preg_match('/^\+?[0-9\s\-]{8,18}$/', $value) ? 'Please enter a valid phone number.' : null,
                'numeric'  => $value !== '' && !is_numeric($value) ? "$label must be a number." : null,
                default    => null,
            };
            if ($error) {
                $errors[$field] = $error;
                break;
            }
        }
    }
    return $errors;
}
