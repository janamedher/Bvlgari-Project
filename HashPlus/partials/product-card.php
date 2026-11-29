<?php
defined('BASE_PATH') || exit;
 /** @var array $product */ ?>
<article class="product-card reveal">
    <a href="<?= product_url($product) ?>" class="product-media" aria-label="<?= e($product['name']) ?>">
        <?php if ($product['stock'] <= 0): ?>
            <span class="product-tag tag-muted">Sold out</span>
        <?php elseif ($product['stock'] <= 5): ?>
            <span class="product-tag">Only <?= (int) $product['stock'] ?> left</span>
        <?php elseif ($product['is_featured']): ?>
            <span class="product-tag">Signature</span>
        <?php endif; ?>
        <img src="<?= e(image_url($product['image'])) ?>" alt="<?= e($product['name']) ?>" loading="lazy">
    </a>
    <div class="product-body">
        <?php if ($product['collection']): ?>
            <span class="product-collection"><?= e($product['collection']) ?></span>
        <?php endif; ?>
        <h3 class="product-title"><a href="<?= product_url($product) ?>"><?= e($product['name']) ?></a></h3>
        <p class="product-desc"><?= e(str_limit($product['description'], 95)) ?></p>
        <div class="product-meta">
            <span class="price"><?= money($product['price']) ?></span>
            <?php if ($product['size_ml']): ?><span class="size"><?= (int) $product['size_ml'] ?> ml</span><?php endif; ?>
        </div>
        <button class="add-to-cart" <?= product_cart_attrs($product) ?> <?= $product['stock'] <= 0 ? 'disabled' : '' ?>>
            <?= $product['stock'] <= 0 ? 'Sold out' : '<i class="fas fa-bag-shopping me-2"></i>Add to Cart' ?>
        </button>
    </div>
</article>
