<?php
/**
 * POST /api/cart.php   { items: [{id, quantity}] }
 * Returns server-verified prices, stock and totals for the cart (used by the checkout summary
 * and to refresh stale prices kept in the browser).
 */
require __DIR__ . '/../includes/bootstrap.php';

if (!is_post()) {
    json_response(['ok' => false, 'message' => 'Method not allowed.'], 405);
}

$items  = normalize_cart_items(json_body()['items'] ?? []);
$priced = price_cart($items);

// Also report products that exist but are short on stock, so the UI can clamp quantities.
$available = [];
if ($items) {
    $marks = implode(',', array_fill(0, count($items), '?'));
    foreach (db_all("SELECT id, name, price, stock, image FROM products WHERE id IN ($marks) AND is_active = 1", array_keys($items)) as $p) {
        $available[] = [
            'id'    => (int) $p['id'],
            'name'  => $p['name'],
            'price' => (float) $p['price'],
            'stock' => (int) $p['stock'],
            'image' => image_url($p['image']),
        ];
    }
}

json_response([
    'ok'       => true,
    'products' => $available,
    'subtotal' => $priced['subtotal'],
    'shipping' => $priced['shipping'],
    'total'    => $priced['total'],
    'errors'   => $priced['errors'],
]);
