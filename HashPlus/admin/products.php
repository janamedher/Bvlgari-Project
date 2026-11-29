<?php
require __DIR__ . '/../includes/bootstrap.php';
require_admin();

if (is_post()) {
    require_csrf();
    $id = (int) input('id');
    if (input('action') === 'delete' && $id) {
        $result = product_delete($id);
        flash('success', $result === 'hidden'
            ? 'This product has orders, so it was hidden from the store instead of deleted.'
            : 'Product deleted.');
    }
    if (input('action') === 'toggle' && $id) {
        db_query('UPDATE products SET is_active = 1 - is_active, updated_at = ? WHERE id = ?', [now(), $id]);
        flash('success', 'Product visibility updated.');
    }
    redirect('admin/products.php');
}

$q = input('q');
$products = product_list(['q' => $q, 'include_inactive' => true, 'sort' => 'newest']);

$pageTitle = 'Products';
$adminTab  = 'products';
require __DIR__ . '/_header.php';
?>
<div class="admin-toolbar">
    <form method="GET" class="admin-search">
        <i class="fas fa-magnifying-glass"></i>
        <input type="search" name="q" value="<?= e($q) ?>" placeholder="Search products…">
    </form>
    <a href="<?= url('admin/product-form.php') ?>" class="btn-gold btn-sm"><i class="fas fa-plus me-2"></i>New product</a>
</div>

<div class="card-luxury p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table luxe-table mb-0 align-middle">
            <thead><tr><th>Product</th><th>Category</th><th>Price</th><th>Stock</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
                <?php foreach ($products as $p): ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <img src="<?= e(image_url($p['image'])) ?>" alt="" class="thumb">
                                <div>
                                    <div class="fw-semibold"><?= e($p['name']) ?></div>
                                    <small class="text-muted"><?= e($p['collection'] ?? '') ?><?= $p['size_ml'] ? ' · ' . (int) $p['size_ml'] . ' ml' : '' ?></small>
                                </div>
                            </div>
                        </td>
                        <td><?= e(PRODUCT_CATEGORIES[$p['category']] ?? $p['category']) ?></td>
                        <td><?= money($p['price']) ?></td>
                        <td><span class="<?= $p['stock'] <= 5 ? 'text-warning fw-semibold' : '' ?>"><?= (int) $p['stock'] ?></span></td>
                        <td>
                            <?= $p['is_active'] ? '<span class="status-badge status-delivered">Active</span>' : '<span class="status-badge status-cancelled">Hidden</span>' ?>
                            <?= $p['is_featured'] ? '<span class="status-badge status-processing ms-1">Featured</span>' : '' ?>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="<?= product_url($p) ?>" target="_blank" class="icon-btn sm" title="View in store"><i class="fas fa-eye"></i></a>
                            <a href="<?= url('admin/product-form.php?id=' . $p['id']) ?>" class="icon-btn sm" title="Edit"><i class="fas fa-pen"></i></a>
                            <form method="POST" class="d-inline">
                                <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                                <button name="action" value="toggle" class="icon-btn sm" title="<?= $p['is_active'] ? 'Hide' : 'Show' ?>">
                                    <i class="fas fa-<?= $p['is_active'] ? 'eye-slash' : 'rotate-left' ?>"></i></button>
                                <button name="action" value="delete" class="icon-btn sm danger" title="Delete" data-confirm="Delete “<?= e($p['name']) ?>”?">
                                    <i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$products): ?>
                    <tr><td colspan="6" class="text-center text-muted py-5">No products found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require __DIR__ . '/_footer.php'; ?>
