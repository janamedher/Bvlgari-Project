<?php
require __DIR__ . '/../includes/bootstrap.php';
require_login();

$user = current_user();
$errors = [];

if (is_post()) {
    require_csrf();

    if (input('action') === 'profile') {
        $data = ['full_name' => input('full_name'), 'email' => strtolower(input('email')), 'phone' => input('phone')];
        $errors = validate($data, [
            'full_name' => ['required', 'min:3', 'max:120'],
            'email'     => ['required', 'email', 'max:190'],
            'phone'     => ['phone'],
        ]);
        if (!$errors && db_value('SELECT id FROM users WHERE email = ? AND id <> ?', [$data['email'], $user['id']])) {
            $errors['email'] = 'This email is already used by another account.';
        }
        if (!$errors) {
            db_query('UPDATE users SET full_name = ?, email = ?, phone = ? WHERE id = ?', [$data['full_name'], $data['email'], $data['phone'] ?: null, $user['id']]);
            flash('success', 'Your profile has been updated.');
            redirect('account/profile.php');
        }
    }

    if (input('action') === 'password') {
        $current = (string) ($_POST['current_password'] ?? '');
        $new     = (string) ($_POST['new_password'] ?? '');
        $hash    = db_value('SELECT password FROM users WHERE id = ?', [$user['id']]);
        if (!password_verify($current, (string) $hash)) {
            $errors['current_password'] = 'Your current password is incorrect.';
        } elseif (strlen($new) < 8 || !preg_match('/[A-Za-z]/', $new) || !preg_match('/\d/', $new)) {
            $errors['new_password'] = 'New password must be at least 8 characters with a letter and a number.';
        } elseif ($new !== ($_POST['new_password_confirm'] ?? '')) {
            $errors['new_password'] = 'New passwords do not match.';
        } else {
            db_query('UPDATE users SET password = ? WHERE id = ?', [password_hash($new, PASSWORD_DEFAULT), $user['id']]);
            session_regenerate_id(true);
            flash('success', 'Your password has been changed.');
            redirect('account/profile.php');
        }
    }
}

$field = function (string $name) use ($errors): string {
    return isset($errors[$name]) ? ' is-invalid' : '';
};

$pageTitle = 'Profile';
require BASE_PATH . '/partials/head.php';
require BASE_PATH . '/partials/navbar.php';
?>
<main id="main" class="page-top">
    <div class="container section pt-4">
        <?php $tab = 'profile'; require BASE_PATH . '/partials/account-nav.php'; ?>

        <div class="row g-4">
            <div class="col-lg-6">
                <form method="POST" class="card-luxury luxe-form h-100" novalidate>
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="profile">
                    <h2 class="form-section-title">Personal details</h2>
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input class="form-control" value="<?= e($user['username']) ?>" disabled>
                    </div>
                    <div class="mb-3">
                        <label for="full_name" class="form-label">Full name</label>
                        <input id="full_name" name="full_name" class="form-control<?= $field('full_name') ?>" value="<?= e($_POST['full_name'] ?? $user['full_name']) ?>" required>
                        <div class="invalid-feedback"><?= e($errors['full_name'] ?? '') ?></div>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input id="email" type="email" name="email" class="form-control<?= $field('email') ?>" value="<?= e($_POST['email'] ?? $user['email']) ?>" required>
                        <div class="invalid-feedback"><?= e($errors['email'] ?? '') ?></div>
                    </div>
                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone <span class="text-muted">(used to pre-fill checkout)</span></label>
                        <input id="phone" type="tel" name="phone" class="form-control<?= $field('phone') ?>" value="<?= e($_POST['phone'] ?? $user['phone']) ?>">
                        <div class="invalid-feedback"><?= e($errors['phone'] ?? '') ?></div>
                    </div>
                    <button class="btn-gold">Save changes</button>
                </form>
            </div>

            <div class="col-lg-6">
                <form method="POST" class="card-luxury luxe-form h-100" novalidate>
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="password">
                    <h2 class="form-section-title">Change password</h2>
                    <div class="mb-3">
                        <label for="current_password" class="form-label">Current password</label>
                        <input id="current_password" type="password" name="current_password" class="form-control<?= $field('current_password') ?>" autocomplete="current-password" required>
                        <div class="invalid-feedback"><?= e($errors['current_password'] ?? '') ?></div>
                    </div>
                    <div class="mb-3">
                        <label for="new_password" class="form-label">New password</label>
                        <input id="new_password" type="password" name="new_password" class="form-control<?= $field('new_password') ?>" autocomplete="new-password" required minlength="8">
                        <div class="invalid-feedback"><?= e($errors['new_password'] ?? '') ?></div>
                    </div>
                    <div class="mb-3">
                        <label for="new_password_confirm" class="form-label">Confirm new password</label>
                        <input id="new_password_confirm" type="password" name="new_password_confirm" class="form-control" autocomplete="new-password" required>
                    </div>
                    <button class="btn-outline-gold">Update password</button>
                </form>
            </div>
        </div>
    </div>
</main>
<?php require BASE_PATH . '/partials/footer.php'; ?>
