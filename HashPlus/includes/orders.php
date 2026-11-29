<?php
/**
 * Orders & contact messages.
 */

const ORDER_STATUSES = [
    'pending'    => 'Pending',
    'processing' => 'Processing',
    'shipped'    => 'Shipped',
    'delivered'  => 'Delivered',
    'cancelled'  => 'Cancelled',
];

function shipping_for(float $subtotal): float
{
    return $subtotal >= config('app.free_shipping_threshold') || $subtotal <= 0 ? 0.0 : (float) config('app.shipping_fee');
}

/**
 * Normalise a client cart into [product_id => quantity].
 */
function normalize_cart_items($items): array
{
    $clean = [];
    if (!is_array($items)) {
        return $clean;
    }
    foreach ($items as $item) {
        $id  = (int) ($item['id'] ?? 0);
        $qty = (int) ($item['quantity'] ?? 0);
        if ($id > 0 && $qty > 0) {
            $clean[$id] = min(99, ($clean[$id] ?? 0) + $qty);
        }
    }
    return $clean;
}

/**
 * Price a cart from the database - never trust prices or totals sent by the browser.
 * @return array{lines:array,subtotal:float,shipping:float,total:float,errors:array}
 */
function price_cart(array $items): array
{
    $lines = [];
    $errors = [];
    $subtotal = 0.0;

    if ($items) {
        $marks = implode(',', array_fill(0, count($items), '?'));
        $products = db_all("SELECT * FROM products WHERE id IN ($marks) AND is_active = 1", array_keys($items));
        $byId = array_column($products, null, 'id');

        foreach ($items as $id => $qty) {
            $p = $byId[$id] ?? null;
            if (!$p) {
                $errors[] = 'One of the products in your cart is no longer available.';
                continue;
            }
            if ($p['stock'] < $qty) {
                $errors[] = $p['stock'] > 0
                    ? "Only {$p['stock']} left of {$p['name']}."
                    : "{$p['name']} is out of stock.";
                continue;
            }
            $line = round((float) $p['price'] * $qty, 2);
            $subtotal += $line;
            $lines[] = ['product' => $p, 'quantity' => $qty, 'unit_price' => (float) $p['price'], 'line_total' => $line];
        }
    }

    $shipping = shipping_for($subtotal);
    return [
        'lines'    => $lines,
        'subtotal' => round($subtotal, 2),
        'shipping' => $shipping,
        'total'    => round($subtotal + $shipping, 2),
        'errors'   => $errors,
    ];
}

function generate_order_number(): string
{
    do {
        $number = 'BV-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
    } while (db_value('SELECT id FROM orders WHERE order_number = ?', [$number]));
    return $number;
}

/**
 * Create an order in a single transaction (stock is reserved atomically).
 * @return array{ok:bool, errors?:array, order?:array}
 */
function place_order(array $customer, array $items, ?int $userId): array
{
    $priced = price_cart($items);
    if (!$items) {
        return ['ok' => false, 'errors' => ['Your cart is empty.']];
    }
    if ($priced['errors']) {
        return ['ok' => false, 'errors' => $priced['errors']];
    }

    $pdo = db();
    $pdo->beginTransaction();
    try {
        foreach ($priced['lines'] as $line) {
            $stmt = db_query(
                'UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?',
                [$line['quantity'], $line['product']['id'], $line['quantity']]
            );
            if ($stmt->rowCount() !== 1) {
                throw new DomainException("{$line['product']['name']} just sold out. Please update your cart.");
            }
        }

        $number = generate_order_number();
        db_query(
            'INSERT INTO orders (order_number, user_id, customer_name, email, phone, city, address, notes, subtotal, shipping, total, status, created_at, updated_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [
                $number, $userId, $customer['customer_name'], strtolower($customer['customer_email']), $customer['customer_phone'],
                $customer['customer_city'], $customer['customer_address'], $customer['notes'] ?: null,
                $priced['subtotal'], $priced['shipping'], $priced['total'], 'pending', now(), now(),
            ]
        );
        $orderId = (int) $pdo->lastInsertId();

        foreach ($priced['lines'] as $line) {
            db_query(
                'INSERT INTO order_items (order_id, product_id, product_name, unit_price, quantity, line_total) VALUES (?, ?, ?, ?, ?, ?)',
                [$orderId, $line['product']['id'], $line['product']['name'], $line['unit_price'], $line['quantity'], $line['line_total']]
            );
        }
        $pdo->commit();
    } catch (DomainException $e) {
        $pdo->rollBack();
        return ['ok' => false, 'errors' => [$e->getMessage()]];
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }

    return ['ok' => true, 'order' => order_find($orderId)];
}

function order_find(int $id): ?array
{
    $order = db_one('SELECT * FROM orders WHERE id = ?', [$id]);
    if ($order) {
        $order['items'] = db_all(
            'SELECT oi.*, p.image, p.slug FROM order_items oi LEFT JOIN products p ON p.id = oi.product_id WHERE oi.order_id = ? ORDER BY oi.id',
            [$id]
        );
    }
    return $order;
}

function order_find_by_number(string $number): ?array
{
    $id = db_value('SELECT id FROM orders WHERE order_number = ?', [$number]);
    return $id ? order_find((int) $id) : null;
}

function orders_for_user(int $userId): array
{
    return db_all(
        'SELECT o.*, (SELECT SUM(quantity) FROM order_items WHERE order_id = o.id) AS item_count
         FROM orders o WHERE user_id = ? ORDER BY created_at DESC, id DESC',
        [$userId]
    );
}

function order_list(?string $status = null, string $q = ''): array
{
    $where = [];
    $params = [];
    if ($status && isset(ORDER_STATUSES[$status])) {
        $where[] = 'o.status = ?';
        $params[] = $status;
    }
    if ($q !== '') {
        $where[] = '(o.order_number LIKE ? OR o.customer_name LIKE ? OR o.email LIKE ? OR o.phone LIKE ?)';
        $like = "%$q%";
        array_push($params, $like, $like, $like, $like);
    }
    return db_all(
        'SELECT o.*, (SELECT SUM(quantity) FROM order_items WHERE order_id = o.id) AS item_count FROM orders o'
        . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . ' ORDER BY o.created_at DESC, o.id DESC',
        $params
    );
}

/**
 * Change status; cancelling an order returns its items to stock.
 */
function order_update_status(int $id, string $status): bool
{
    $order = order_find($id);
    if (!$order || !isset(ORDER_STATUSES[$status]) || $order['status'] === $status) {
        return false;
    }
    $pdo = db();
    $pdo->beginTransaction();
    $sign = null;
    if ($status === 'cancelled') $sign = '+';
    elseif ($order['status'] === 'cancelled') $sign = '-';
    if ($sign) {
        foreach ($order['items'] as $item) {
            if (!$item['product_id']) continue;
            $q = (int) $item['quantity'];
            if ($sign === '+') {
                db_query('UPDATE products SET stock = stock + ? WHERE id = ?', [$q, $item['product_id']]);
            } else {   // re-opening a cancelled order: take the stock again (never below zero, portable SQL)
                db_query('UPDATE products SET stock = CASE WHEN stock >= ? THEN stock - ? ELSE 0 END WHERE id = ?', [$q, $q, $item['product_id']]);
            }
        }
    }
    db_query('UPDATE orders SET status = ?, updated_at = ? WHERE id = ?', [$status, now(), $id]);
    $pdo->commit();
    return true;
}

function status_badge(string $status): string
{
    return '<span class="status-badge status-' . e($status) . '">' . e(ORDER_STATUSES[$status] ?? $status) . '</span>';
}

// ---------------------------------------------------------------- Contact messages

function message_create(array $data): void
{
    db_query(
        'INSERT INTO messages (name, email, subject, message, is_read, created_at) VALUES (?, ?, ?, ?, 0, ?)',
        [$data['name'], strtolower($data['email']), $data['subject'] ?: null, $data['message'], now()]
    );
}

// ---------------------------------------------------------------- Dashboard

function dashboard_stats(): array
{
    return [
        'revenue'   => (float) db_value("SELECT COALESCE(SUM(total), 0) FROM orders WHERE status <> 'cancelled'"),
        'orders'    => (int) db_value('SELECT COUNT(*) FROM orders'),
        'pending'   => (int) db_value("SELECT COUNT(*) FROM orders WHERE status = 'pending'"),
        'customers' => (int) db_value("SELECT COUNT(*) FROM users WHERE role = 'customer'"),
        'products'  => (int) db_value('SELECT COUNT(*) FROM products WHERE is_active = 1'),
        'low_stock' => db_all('SELECT id, name, stock FROM products WHERE is_active = 1 AND stock <= 5 ORDER BY stock ASC'),
        'unread'    => (int) db_value('SELECT COUNT(*) FROM messages WHERE is_read = 0'),
        'top'       => db_all(
            "SELECT oi.product_name, SUM(oi.quantity) AS qty, SUM(oi.line_total) AS revenue
             FROM order_items oi JOIN orders o ON o.id = oi.order_id WHERE o.status <> 'cancelled'
             GROUP BY oi.product_name ORDER BY qty DESC LIMIT 5"
        ),
        'recent'    => db_all('SELECT * FROM orders ORDER BY created_at DESC, id DESC LIMIT 6'),
    ];
}
