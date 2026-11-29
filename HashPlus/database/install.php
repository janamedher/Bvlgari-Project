<?php
/**
 * Creates the tables, an admin account and the demo products.
 *
 *   php database/install.php            # install (safe to run again, skips existing data)
 *   php database/install.php --fresh    # drop everything and start over
 *
 * Use DB_DRIVER=sqlite for a zero-setup run:
 *   DB_DRIVER=sqlite php database/install.php
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Run this script from the command line: php database/install.php');
}

require __DIR__ . '/../includes/bootstrap.php';

$fresh  = in_array('--fresh', $argv, true);
$cfg    = config('db');
$driver = $cfg['driver'];

echo "Driver: $driver\n";

if ($driver === 'mysql') {
    // Create the database first (connect without selecting one).
    $server = new PDO(
        sprintf('mysql:host=%s;port=%d;charset=utf8mb4', $cfg['host'], $cfg['port']),
        $cfg['username'],
        $cfg['password'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    $server->exec("CREATE DATABASE IF NOT EXISTS `{$cfg['database']}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
}

$pdo = db();

if ($fresh) {
    echo "Dropping tables…\n";
    if ($driver === 'mysql') $pdo->exec('SET FOREIGN_KEY_CHECKS = 0');
    foreach (['order_items', 'orders', 'messages', 'products', 'users'] as $table) {
        $pdo->exec("DROP TABLE IF EXISTS $table");
    }
    if ($driver === 'mysql') $pdo->exec('SET FOREIGN_KEY_CHECKS = 1');
}

$sql = file_get_contents(__DIR__ . "/schema.$driver.sql");
$sql = preg_replace('/^\s*--.*$/m', '', $sql);                          // comments
$sql = preg_replace('/^\s*(CREATE DATABASE|USE)\b.*$/mi', '', $sql);   // database is handled above
foreach (array_filter(array_map('trim', explode(';', $sql))) as $statement) {
    $pdo->exec($statement);
}
echo "Tables ready.\n";

// --- Admin account
if (!db_value("SELECT COUNT(*) FROM users WHERE role = 'admin'")) {
    $password = getenv('ADMIN_PASSWORD') ?: 'Admin@12345';
    db_query(
        'INSERT INTO users (username, email, password, full_name, role, created_at) VALUES (?, ?, ?, ?, ?, ?)',
        ['admin', 'admin@bvlgari.local', password_hash($password, PASSWORD_DEFAULT), 'Store Admin', 'admin', now()]
    );
    echo "Admin created → username: admin   password: $password   (change it after first login!)\n";
}

// --- Demo products
if (!db_value('SELECT COUNT(*) FROM products')) {
    $products = require __DIR__ . '/seed_products.php';
    $i = count($products);
    foreach ($products as $p) {
        // Stagger creation dates so "Newest" sorting is meaningful.
        $created = date('Y-m-d H:i:s', strtotime('-' . $i-- . ' days'));
        db_query(
            'INSERT INTO products (name, slug, collection, category, description, notes, size_ml, price, stock, image, is_featured, is_active, created_at, updated_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1, ?, ?)',
            [$p['name'], slugify($p['name']), $p['collection'], $p['category'], $p['description'], $p['notes'],
             $p['size_ml'], $p['price'], $p['stock'], $p['image'], $p['is_featured'], $created, $created]
        );
    }
    echo count($products) . " demo products added.\n";
}

echo "Done ✔\n";
