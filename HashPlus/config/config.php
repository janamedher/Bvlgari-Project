<?php
/**
 * Application configuration.
 *
 * Every value can be overridden with an environment variable, or by creating
 * config/config.local.php that returns an array with the keys you want to change.
 * config.local.php is git-ignored, so credentials never end up in the repository.
 */

$env = static fn(string $key, $default = null) => ($v = getenv($key)) !== false ? $v : $default;

$config = [
    'app' => [
        'name'     => 'Bvlgari Perfumes',
        'debug'    => filter_var($env('APP_DEBUG', 'false'), FILTER_VALIDATE_BOOLEAN),
        'currency' => 'SAR',
        'timezone' => 'Asia/Riyadh',
        'shipping_fee'            => 25.00,
        'free_shipping_threshold' => 500.00,
        'vat_rate'                => 0.15,          // Saudi VAT, prices are shown VAT-inclusive
    ],

    'db' => [
        // "mysql" for XAMPP / production, "sqlite" for a zero-setup local run.
        'driver'   => $env('DB_DRIVER', 'mysql'),
        'host'     => $env('DB_HOST', '127.0.0.1'),
        'port'     => (int) $env('DB_PORT', 3306),
        'database' => $env('DB_DATABASE', 'bvlgari_db'),
        'username' => $env('DB_USERNAME', 'root'),
        'password' => $env('DB_PASSWORD', ''),
        'sqlite_path' => $env('DB_SQLITE_PATH', __DIR__ . '/../database/bvlgari.sqlite'),
    ],

    'uploads' => [
        'dir'       => __DIR__ . '/../assets/images/products',
        'public'    => 'assets/images/products',
        'max_bytes' => 3 * 1024 * 1024,
        'mimes'     => ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/avif' => 'avif'],
    ],
];

$local = __DIR__ . '/config.local.php';
if (is_file($local)) {
    $config = array_replace_recursive($config, require $local);
}

return $config;
