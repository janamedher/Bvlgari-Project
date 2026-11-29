<?php
require __DIR__ . '/includes/bootstrap.php';

$keyword  = mb_substr(input('q'), 0, 80);
$category = input('category');
$sort     = array_key_exists(input('sort'), PRODUCT_SORTS) ? input('sort') : 'newest';

$products = product_list(['q' => $keyword, 'category' => $category, 'sort' => $sort]);

$pageTitle = $keyword ? "Search: $keyword" : 'Shop';
require __DIR__ . '/partials/head.php';
require __DIR__ . '/partials/navbar.php';

/** Build a shop URL keeping the current filters. */
$link = function (array $changes) use ($keyword, $category, $sort): string {
    $q = array_filter(array_merge(['q' => $keyword, 'category' => $category, 'sort' => $sort === 'newest' ? '' : $sort], $changes));
    return url('shop.php' . ($q ? '?' . http_build_query($q) : ''));
};
?>

<main id="main" class="page-top">
    <section class="page-hero">
        <div class="container">
            <span class="eyebrow">Shop</span>
            <h1 class="section-title">
                <?= $keyword ? 'Results for “' . e($keyword) . '”' : 'The Perfume Collection' ?>
            </h1>
            <p class="text-muted mb-0"><?= count($products) ?> fragrance<?= count($products) === 1 ? '' : 's' ?></p>
        </div>
    </section>

    <section class="container section pt-4">
        <div class="shop-toolbar">
            <div class="chip-group" role="group" aria-label="Filter by category">
                <a href="<?= $link(['category' => '']) ?>" class="chip<?= $category === '' ? ' active' : '' ?>">All</a>
                <?php foreach (PRODUCT_CATEGORIES as $key => $label): ?>
                    <a href="<?= $link(['category' => $key]) ?>" class="chip<?= $category === $key ? ' active' : '' ?>"><?= e($label) ?></a>
                <?php endforeach; ?>
            </div>

            <form method="GET" action="<?= url('shop.php') ?>" class="d-flex align-items-center gap-2">
                <?php if ($keyword): ?><input type="hidden" name="q" value="<?= e($keyword) ?>"><?php endif; ?>
                <?php if ($category): ?><input type="hidden" name="category" value="<?= e($category) ?>"><?php endif; ?>
                <label for="sort" class="small text-muted text-nowrap">Sort by</label>
                <select id="sort" name="sort" class="form-select form-select-sm luxe-select" onchange="this.form.submit()">
                    <?php foreach (PRODUCT_SORTS as $key => $label): ?>
                        <option value="<?= e($key) ?>" <?= $sort === $key ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
                <noscript><button class="btn btn-sm btn-outline-gold">Apply</button></noscript>
            </form>
        </div>

        <?php if ($products): ?>
            <div class="product-grid">
                <?php foreach ($products as $product): ?>
                    <?php require __DIR__ . '/partials/product-card.php'; ?>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-magnifying-glass"></i>
                <p>No perfumes match your search.</p>
                <a href="<?= url('shop.php') ?>" class="btn-outline-gold">Clear filters</a>
            </div>
        <?php endif; ?>
    </section>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
