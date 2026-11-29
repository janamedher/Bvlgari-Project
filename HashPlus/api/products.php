<?php
/**
 * GET /api/products.php[?q=&category=&sort=&id=]
 * Public read-only product catalogue as JSON.
 */
require __DIR__ . '/../includes/bootstrap.php';

$public = static fn(array $p): array => [
    'id'          => (int) $p['id'],
    'name'        => $p['name'],
    'slug'        => $p['slug'],
    'collection'  => $p['collection'],
    'category'    => $p['category'],
    'description' => $p['description'],
    'notes'       => product_notes($p),
    'size_ml'     => $p['size_ml'] ? (int) $p['size_ml'] : null,
    'price'       => (float) $p['price'],
    'in_stock'    => $p['stock'] > 0,
    'image'       => image_url($p['image']),
    'url'         => product_url($p),
];

if (input('id') !== '') {
    $product = product_find((int) input('id'));
    $product ? json_response(['ok' => true, 'product' => $public($product)])
             : json_response(['ok' => false, 'message' => 'Product not found.'], 404);
}

$products = product_list([
    'q'        => mb_substr(input('q'), 0, 80),
    'category' => input('category'),
    'sort'     => input('sort', 'newest'),
]);

json_response(['ok' => true, 'count' => count($products), 'products' => array_map($public, $products)]);
