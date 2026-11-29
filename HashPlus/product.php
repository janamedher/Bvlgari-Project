<?php
require __DIR__ . '/includes/bootstrap.php';

$product = input('slug') !== ''
    ? product_find_by_slug(input('slug'))
    : product_find((int) input('id'));

if (!$product) {
    http_response_code(404);
    require __DIR__ . '/partials/error.php';
    exit;
}

$notes   = product_notes($product);
$related = product_related($product);

$pageTitle       = $product['name'];
$pageDescription = str_limit($product['description'], 155);
require __DIR__ . '/partials/head.php';
require __DIR__ . '/partials/navbar.php';
?>

<main id="main" class="page-top">
    <div class="container section pt-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb luxe-breadcrumb">
                <li class="breadcrumb-item"><a href="<?= url('index.php') ?>">Home</a></li>
                <li class="breadcrumb-item"><a href="<?= url('shop.php') ?>">Shop</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= e($product['name']) ?></li>
            </ol>
        </nav>

        <div class="row g-5 align-items-center product-detail">
            <div class="col-lg-6">
                <div class="detail-media">
                    <img src="<?= e(image_url($product['image'])) ?>" alt="<?= e($product['name']) ?>">
                </div>
            </div>

            <div class="col-lg-6">
                <?php if ($product['collection']): ?>
                    <span class="eyebrow"><?= e($product['collection']) ?></span>
                <?php endif; ?>
                <h1 class="detail-title"><?= e($product['name']) ?></h1>
                <div class="detail-meta">
                    <span class="price"><?= money($product['price']) ?></span>
                    <?php if ($product['size_ml']): ?><span class="pill"><?= (int) $product['size_ml'] ?> ml</span><?php endif; ?>
                    <span class="pill"><?= e(PRODUCT_CATEGORIES[$product['category']] ?? ucfirst($product['category'])) ?></span>
                </div>

                <p class="detail-desc"><?= nl2br(e($product['description'])) ?></p>

                <?php if ($notes): ?>
                    <div class="notes-pyramid">
                        <?php foreach ($notes as $layer => $value): ?>
                            <div class="note-row">
                                <span class="note-layer"><?= e($layer) ?> notes</span>
                                <span class="note-value"><?= e($value) ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <?php if ($product['stock'] > 0): ?>
                    <div class="d-flex flex-wrap gap-3 align-items-center mt-4">
                        <div class="qty-control" data-qty-for="detail">
                            <button type="button" data-step="-1" aria-label="Decrease quantity">−</button>
                            <input type="number" id="detail-qty" value="1" min="1" max="<?= min(10, (int) $product['stock']) ?>" aria-label="Quantity">
                            <button type="button" data-step="1" aria-label="Increase quantity">+</button>
                        </div>
                        <button class="add-to-cart btn-gold flex-grow-1" data-qty-input="detail-qty" <?= product_cart_attrs($product) ?>>
                            <i class="fas fa-bag-shopping me-2"></i>Add to Cart
                        </button>
                    </div>
                    <p class="stock-note mt-3">
                        <i class="fas fa-circle"></i>
                        <?= $product['stock'] <= 5 ? 'Only ' . (int) $product['stock'] . ' left in stock' : 'In stock, ships within 2 business days' ?>
                    </p>
                <?php else: ?>
                    <button class="btn-gold w-100 mt-4" disabled>Sold out</button>
                <?php endif; ?>

                <ul class="detail-perks list-unstyled">
                    <li><i class="fas fa-truck-fast"></i> Free shipping over <?= money(config('app.free_shipping_threshold')) ?></li>
                    <li><i class="fas fa-gift"></i> Complimentary gift wrapping</li>
                    <li><i class="fas fa-money-bill-wave"></i> Cash on delivery available</li>
                </ul>
            </div>
        </div>
    </div>

    <?php if ($related): ?>
        <section class="container section pt-0">
            <header class="section-header">
                <h2 class="section-title">You may also like</h2>
            </header>
            <div class="product-grid">
                <?php foreach ($related as $product): ?>
                    <?php require __DIR__ . '/partials/product-card.php'; ?>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
