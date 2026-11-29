<?php
/**
 * Product data access.
 */

const PRODUCT_CATEGORIES = ['women' => 'Women', 'men' => 'Men', 'unisex' => 'Unisex'];

const PRODUCT_SORTS = [
    'newest'     => 'Newest',
    'price_asc'  => 'Price: low to high',
    'price_desc' => 'Price: high to low',
    'name'       => 'Name A–Z',
];

/**
 * @param array{q?:string,category?:string,sort?:string,featured?:bool,include_inactive?:bool,limit?:int} $f
 */
function product_list(array $f = []): array
{
    $where = [];
    $params = [];

    if (empty($f['include_inactive'])) {
        $where[] = 'is_active = 1';
    }
    if (!empty($f['q'])) {
        $where[] = '(name LIKE ? OR description LIKE ? OR collection LIKE ? OR notes LIKE ?)';
        $like = '%' . $f['q'] . '%';
        array_push($params, $like, $like, $like, $like);
    }
    if (!empty($f['category']) && isset(PRODUCT_CATEGORIES[$f['category']])) {
        $where[] = 'category = ?';
        $params[] = $f['category'];
    }
    if (!empty($f['featured'])) {
        $where[] = 'is_featured = 1';
    }
    if (!empty($f['exclude_id'])) {
        $where[] = 'id <> ?';
        $params[] = (int) $f['exclude_id'];
    }

    $order = match ($f['sort'] ?? 'newest') {
        'price_asc'  => 'price ASC',
        'price_desc' => 'price DESC',
        'name'       => 'name ASC',
        default      => 'created_at DESC, id DESC',
    };

    $sql = 'SELECT * FROM products' . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . " ORDER BY $order";
    if (!empty($f['limit'])) {
        $sql .= ' LIMIT ' . (int) $f['limit'];
    }
    return db_all($sql, $params);
}

function product_find(int $id, bool $includeInactive = false): ?array
{
    return db_one('SELECT * FROM products WHERE id = ?' . ($includeInactive ? '' : ' AND is_active = 1'), [$id]);
}

function product_find_by_slug(string $slug): ?array
{
    return db_one('SELECT * FROM products WHERE slug = ? AND is_active = 1', [$slug]);
}

function product_related(array $product, int $limit = 4): array
{
    $related = product_list(['category' => $product['category'], 'exclude_id' => $product['id'], 'limit' => $limit]);
    if (count($related) < $limit) {
        $ids = array_column($related, 'id');
        foreach (product_list(['exclude_id' => $product['id'], 'limit' => $limit * 2]) as $p) {
            if (count($related) >= $limit) break;
            if (!in_array($p['id'], $ids, true)) $related[] = $p;
        }
    }
    return $related;
}

/** Notes are stored as "Top: …\nHeart: …\nBase: …". */
function product_notes(array $product): array
{
    $notes = [];
    foreach (preg_split('/\R/', (string) ($product['notes'] ?? '')) as $line) {
        if (str_contains($line, ':')) {
            [$k, $v] = array_map('trim', explode(':', $line, 2));
            if ($k !== '' && $v !== '') $notes[$k] = $v;
        }
    }
    return $notes;
}

function product_url(array $product): string
{
    return url('product.php?slug=' . urlencode($product['slug']));
}

/** Data attributes used by the JS cart. */
function product_cart_attrs(array $p): string
{
    return sprintf(
        'data-id="%d" data-name="%s" data-price="%s" data-image="%s" data-stock="%d"',
        $p['id'],
        e($p['name']),
        e(number_format((float) $p['price'], 2, '.', '')),
        e(image_url($p['image'])),
        (int) $p['stock']
    );
}

// ---------------------------------------------------------------- Admin writes

function product_unique_slug(string $name, ?int $ignoreId = null): string
{
    $base = slugify($name);
    $slug = $base;
    $i = 2;
    while (db_value('SELECT id FROM products WHERE slug = ?' . ($ignoreId ? ' AND id <> ' . (int) $ignoreId : ''), [$slug])) {
        $slug = $base . '-' . $i++;
    }
    return $slug;
}

function product_save(array $data, ?int $id = null): int
{
    $fields = [
        'name'        => $data['name'],
        'slug'        => product_unique_slug($data['name'], $id),
        'collection'  => $data['collection'] ?: null,
        'category'    => $data['category'],
        'description' => $data['description'],
        'notes'       => $data['notes'] ?: null,
        'size_ml'     => (int) $data['size_ml'] ?: null,
        'price'       => round((float) $data['price'], 2),
        'stock'       => max(0, (int) $data['stock']),
        'is_featured' => !empty($data['is_featured']) ? 1 : 0,
        'is_active'   => !empty($data['is_active']) ? 1 : 0,
        'updated_at'  => now(),
    ];
    if (!empty($data['image'])) {
        $fields['image'] = $data['image'];
    }

    if ($id) {
        $set = implode(', ', array_map(fn($k) => "$k = ?", array_keys($fields)));
        db_query("UPDATE products SET $set WHERE id = ?", [...array_values($fields), $id]);
        return $id;
    }

    $fields['created_at'] = now();
    $cols = implode(', ', array_keys($fields));
    $marks = implode(', ', array_fill(0, count($fields), '?'));
    db_query("INSERT INTO products ($cols) VALUES ($marks)", array_values($fields));
    return (int) db()->lastInsertId();
}

/**
 * Validate and store an uploaded product image. Returns the public path, or null if no file was sent.
 * @throws RuntimeException on invalid files
 */
function product_store_upload(array $file): ?string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('The image could not be uploaded.');
    }
    $cfg = config('uploads');
    if ($file['size'] > $cfg['max_bytes']) {
        throw new RuntimeException('The image must be smaller than 3 MB.');
    }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']) ?: '';
    if (!isset($cfg['mimes'][$mime])) {
        throw new RuntimeException('Only JPG, PNG, WEBP or AVIF images are allowed.');
    }
    $name = 'upload-' . date('Ymd-His') . '-' . bin2hex(random_bytes(4)) . '.' . $cfg['mimes'][$mime];
    if (!is_dir($cfg['dir'])) {
        mkdir($cfg['dir'], 0755, true);
    }
    if (!move_uploaded_file($file['tmp_name'], $cfg['dir'] . '/' . $name)) {
        throw new RuntimeException('The image could not be saved.');
    }
    return $cfg['public'] . '/' . $name;
}

/** Products that appear in orders are hidden instead of deleted, so order history stays intact. */
function product_delete(int $id): string
{
    if (db_value('SELECT COUNT(*) FROM order_items WHERE product_id = ?', [$id])) {
        db_query('UPDATE products SET is_active = 0, updated_at = ? WHERE id = ?', [now(), $id]);
        return 'hidden';
    }
    db_query('DELETE FROM products WHERE id = ?', [$id]);
    return 'deleted';
}
