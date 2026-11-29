<?php
require __DIR__ . '/includes/bootstrap.php';

$return = safe_return_path(input('return'), 'index.php');

if (is_logged_in()) {
    redirect($return);
}

$errors = [];
$data = ['full_name' => '', 'username' => '', 'email' => ''];

if (is_post()) {
    require_csrf();
    $data = [
        'full_name'        => input('full_name'),
        'username'         => input('username'),
        'email'            => strtolower(input('email')),
        'password'         => (string) ($_POST['password'] ?? ''),
        'password_confirm' => (string) ($_POST['password_confirm'] ?? ''),
    ];

    $errors = validate($data, [
        'full_name' => ['required', 'min:3', 'max:120'],
        'username'  => ['required', 'min:3', 'max:50'],
        'email'     => ['required', 'email', 'max:190'],
        'password'  => ['required', 'min:8', 'max:72'],
    ]);
    if (!isset($errors['username']) && !preg_match('/^[A-Za-z0-9_.]+$/', $data['username'])) {
        $errors['username'] = 'Username may only contain letters, numbers, dots and underscores.';
    }
    if (!isset($errors['password']) && (!preg_match('/[A-Za-z]/', $data['password']) || !preg_match('/\d/', $data['password']))) {
        $errors['password'] = 'Password must contain at least one letter and one number.';
    }
    if ($data['password'] !== $data['password_confirm']) {
        $errors['password_confirm'] = 'Passwords do not match.';
    }

    if (!$errors && db_value('SELECT id FROM users WHERE username = ? OR email = ?', [$data['username'], $data['email']])) {
        $errors['username'] = 'This username or email is already registered.';
    }

    if (!$errors) {
        db_query(
            'INSERT INTO users (username, email, password, full_name, role, created_at) VALUES (?, ?, ?, ?, ?, ?)',
            [$data['username'], $data['email'], password_hash($data['password'], PASSWORD_DEFAULT), $data['full_name'], 'customer', now()]
        );
        login_user(['id' => db()->lastInsertId()]);
        flash('success', 'Your account has been created. Welcome to Bvlgari!');
        redirect($return);
    }
}

$pageTitle = 'Create account';
$authTitle = 'Create Account';
require __DIR__ . '/partials/auth-layout-top.php';
?>
    <form method="POST" action="<?= url('register.php') ?>" class="auth-form">
        <?= csrf_field() ?>
        <input type="hidden" name="return" value="<?= e($return) ?>">
        <div class="auth-field">
            <label for="full_name">Full name</label>
            <input type="text" id="full_name" name="full_name" value="<?= e($data['full_name']) ?>" autocomplete="name" required>
        </div>
        <div class="auth-field">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" value="<?= e($data['username']) ?>" autocomplete="username" required pattern="[A-Za-z0-9_.]{3,50}">
        </div>
        <div class="auth-field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= e($data['email']) ?>" autocomplete="email" required>
        </div>
        <div class="auth-field">
            <label for="password">Password</label>
            <div class="password-wrap">
                <input type="password" id="password" name="password" autocomplete="new-password" required minlength="8">
                <button type="button" class="toggle-password" aria-label="Show password"><i class="fas fa-eye"></i></button>
            </div>
            <div class="strength" aria-hidden="true"><span></span></div>
            <small class="field-hint">At least 8 characters, with a letter and a number.</small>
        </div>
        <div class="auth-field">
            <label for="password_confirm">Confirm password</label>
            <input type="password" id="password_confirm" name="password_confirm" autocomplete="new-password" required>
        </div>
        <button type="submit" class="auth-btn">Register</button>
        <p class="auth-link">Already have an account? <a href="<?= url('login.php') ?>">Login</a></p>
    </form>
</main>
<script src="<?= asset('assets/js/auth.js') ?>"></script>
</body>

</html>
