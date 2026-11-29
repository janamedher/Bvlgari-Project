<?php
require __DIR__ . '/../includes/bootstrap.php';
require_admin();

$id = (int) input('id');
$product = $id ? product_find($id, true) : null;
if ($id && !$product) {
    flash('error', 'Product not found.');
    redirect('admin/products.php');
}

$data = $product ?? [
    'name' => '', 'collection' => '', 'category' => 'unisex', 'description' => '', 'notes' => '',
    'size_ml' => 100, 'price' => '', 'stock' => 10, 'image' => null, 'is_featured' => 0, 'is_active' => 1,
];
$errors = [];

if (is_post()) {
    require_csrf();
    $data = array_merge($data, [
        'name'        => input('name'),
        'collection'  => input('collection'),
        'category'    => input('category'),
        'description' => input('description'),
        'notes'       => input('notes'),
        'size_ml'     => input('size_ml'),
        'price'       => input('price'),
        'stock'       => input('stock'),
        'is_featured' => isset($_POST['is_featured']),
        'is_active'   => isset($_POST['is_active']),
    ]);

    $errors = validate($data, [
        'name'        => ['required', 'min:2', 'max:150'],
        'collection'  => ['max:100'],
        'description' => ['required', 'min:10'],
        'size_ml'     => ['numeric'],
        'price'       => ['required', 'numeric'],
        'stock'       => ['required', 'numeric'],
    ]);
    if (!isset(PRODUCT_CATEGORIES[$data['category']])) {
        $errors['category'] = 'Please choose a category.';
    }
    if (!isset($errors['price']) && (float) $data['price'] <= 0) {
        $errors['price'] = 'Price must be greater than zero.';
    }
    if (!isset($errors['stock']) && (int) $data['stock'] < 0) {
        $errors['stock'] = 'Stock cannot be negative.';
    }

    if (!$errors) {
        try {
            $upload = product_store_upload($_FILES['image'] ?? []);
            if ($upload) {
                $data['image'] = $upload;
            } elseif (!$product && !input('image_path')) {
                $errors['image'] = 'Please upload an image.';
            } elseif (input('image_path') !== '') {
                $path = input('image_path');
                if (!preg_match('#^(https?://|assets/)#i', $path) || str_contains($path, '..')) {
                    $errors['image'] = 'The image path must start with assets/ or be a full http(s) URL.';
                } else {
                    $data['image'] = $path;
                }
            }
        } catch (RuntimeException $e) {
            $errors['image'] = $e->getMessage();
        }
    }

    if (!$errors) {
        $savedId = product_save($data, $product['id'] ?? null);
        flash('success', $product ? 'Product updated.' : 'Product created.');
        redirect('admin/product-form.php?id=' . $savedId);
    }
}

$invalid = fn(string $f) => isset($errors[$f]) ? ' is-invalid' : '';
$err     = fn(string $f) => '<div class="invalid-feedback">' . e($errors[$f] ?? '') . '</div>';

$pageTitle = $product ? 'Edit product' : 'New product';
$adminTab  = 'products';
require __DIR__ . '/_header.php';
?>
<a href="<?= url('admin/products.php') ?>" class="text-gold small d-inline-block mb-3"><i class="fas fa-arrow-left me-1"></i>All products</a>

<form method="POST" enctype="multipart/form-data" class="row g-4 luxe-form" novalidate>
    <?= csrf_field() ?>
    <div class="col-xl-8">
        <div class="card-luxury">
            <div class="row g-3">
                <div class="col-md-8">
                    <label for="name" class="form-label">Name</label>
                    <input id="name" name="name" class="form-control<?= $invalid('name') ?>" value="<?= e($data['name']) ?>" required>
                    <?= $err('name') ?>
                </div>
                <div class="col-md-4">
                    <label for="collection" class="form-label">Collection</label>
                    <input id="collection" name="collection" class="form-control<?= $invalid('collection') ?>" value="<?= e($data['collection']) ?>" placeholder="e.g. Le Gemme">
                    <?= $err('collection') ?>
                </div>
                <div class="col-12">
                    <label for="description" class="form-label">Description</label>
                    <textarea id="description" name="description" rows="5" class="form-control<?= $invalid('description') ?>" required><?= e($data['description']) ?></textarea>
                    <?= $err('description') ?>
                </div>
                <div class="col-12">
                    <label for="notes" class="form-label">Fragrance notes <span class="text-muted">- one layer per line, e.g. “Top: Bergamot, Pepper”</span></label>
                    <textarea id="notes" name="notes" rows="3" class="form-control" placeholder="Top: …&#10;Heart: …&#10;Base: …"><?= e($data['notes']) ?></textarea>
                </div>
                <div class="col-md-3">
                    <label for="category" class="form-label">Category</label>
                    <select id="category" name="category" class="form-select<?= $invalid('category') ?>">
                        <?php foreach (PRODUCT_CATEGORIES as $key => $label): ?>
                            <option value="<?= e($key) ?>" <?= $data['category'] === $key ? 'selected' : '' ?>><?= e($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?= $err('category') ?>
                </div>
                <div class="col-md-3">
                    <label for="price" class="form-label">Price (<?= e(config('app.currency')) ?>)</label>
                    <input id="price" name="price" type="number" step="0.01" min="0" class="form-control<?= $invalid('price') ?>" value="<?= e($data['price']) ?>" required>
                    <?= $err('price') ?>
                </div>
                <div class="col-md-3">
                    <label for="stock" class="form-label">Stock</label>
                    <input id="stock" name="stock" type="number" min="0" class="form-control<?= $invalid('stock') ?>" value="<?= e($data['stock']) ?>" required>
                    <?= $err('stock') ?>
                </div>
                <div class="col-md-3">
                    <label for="size_ml" class="form-label">Size (ml)</label>
                    <input id="size_ml" name="size_ml" type="number" min="0" class="form-control<?= $invalid('size_ml') ?>" value="<?= e($data['size_ml']) ?>">
                    <?= $err('size_ml') ?>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="card-luxury mb-4">
            <label class="form-label">Image</label>
            <div class="image-drop">
                <img id="image-preview" src="<?= e(image_url($data['image'])) ?>" alt="Product image preview">
            </div>
            <input type="file" name="image" id="image" accept="image/jpeg,image/png,image/webp,image/avif" class="form-control mt-3<?= $invalid('image') ?>">
            <?= $err('image') ?>
            <small class="text-muted d-block mt-2">JPG, PNG, WEBP or AVIF · max 3 MB</small>
            <details class="mt-2 small">
                <summary class="text-muted">…or use an existing path / URL</summary>
                <input name="image_path" class="form-control form-control-sm mt-2" placeholder="assets/images/products/…" value="">
            </details>
        </div>

        <div class="card-luxury mb-4">
            <div class="form-check form-switch mb-2">
                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" <?= $data['is_active'] ? 'checked' : '' ?>>
                <label class="form-check-label" for="is_active">Visible in store</label>
            </div>
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured" <?= $data['is_featured'] ? 'checked' : '' ?>>
                <label class="form-check-label" for="is_featured">Featured on home page</label>
            </div>
        </div>

        <button class="btn-gold w-100"><i class="fas fa-floppy-disk me-2"></i><?= $product ? 'Save changes' : 'Create product' ?></button>
    </div>
</form>
<?php require __DIR__ . '/_footer.php'; ?>
