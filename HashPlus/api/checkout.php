<?php
/**
 * POST /api/checkout.php  (JSON, X-CSRF-Token header)
 * { customer_name, customer_email, customer_phone, customer_city, customer_address, notes, items: [{id, quantity}] }
 *
 * Totals are calculated on the server from the database - anything price-related sent by the browser is ignored.
 */
require __DIR__ . '/../includes/bootstrap.php';

if (!is_post()) {
    json_response(['ok' => false, 'message' => 'Method not allowed.'], 405);
}
require_csrf();

$data = json_body();
$customer = [];
foreach (['customer_name', 'customer_email', 'customer_phone', 'customer_city', 'customer_address', 'notes'] as $field) {
    $customer[$field] = trim((string) ($data[$field] ?? ''));
}

$errors = validate($customer, [
    'customer_name'    => ['required', 'min:3', 'max:120'],
    'customer_email'   => ['required', 'email', 'max:190'],
    'customer_phone'   => ['required', 'phone'],
    'customer_city'    => ['required', 'max:80'],
    'customer_address' => ['required', 'min:5', 'max:255'],
    'notes'            => ['max:500'],
]);
if ($errors) {
    json_response(['ok' => false, 'message' => 'Please check the highlighted fields.', 'fields' => $errors], 422);
}

$result = place_order($customer, normalize_cart_items($data['items'] ?? []), current_user()['id'] ?? null);

if (!$result['ok']) {
    json_response(['ok' => false, 'message' => implode(' ', $result['errors'])], 409);
}

$order = $result['order'];
$_SESSION['placed_orders'] = array_slice([...($_SESSION['placed_orders'] ?? []), $order['order_number']], -10);

json_response([
    'ok'       => true,
    'order'    => $order['order_number'],
    'redirect' => url('order-success.php?order=' . urlencode($order['order_number'])),
]);
