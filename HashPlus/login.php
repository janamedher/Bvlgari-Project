<?php
require __DIR__ . '/includes/bootstrap.php';

$return = safe_return_path(input('return'), 'index.php');

if (is_logged_in()) {
    redirect($return);
}

$errors = [];
$identifier = '';

if (is_post()) {
    require_csrf();
    $identifier = input('username');
    $password   = (string) ($_POST['password'] ?? '');

    if ($wait = login_lock_seconds()) {
        $errors[] = 'Too many attempts. Please try again in ' . ceil($wait / 60) . ' minute(s).';
    } elseif ($identifier === '' || $password === '') {
        $errors[] = 'Please fill in all fields.';
    } elseif ($user = attempt_login($identifier, $password)) {
        login_user($user);
        flash('success', 'Welcome back, ' . ($user['full_name'] ?: $user['username']) . '!');
        redirect($user['role'] === 'admin' && $return === 'index.php' ? 'admin/index.php' : $return);
    } else {
        register_failed_login();
        // Same message for unknown user / wrong password, so accounts can't be discovered.
        $errors[] = 'Incorrect username or password.';
    }
}

$pageTitle = 'Login';
$authTitle = 'Welcome Back';
require __DIR__ . '/partials/auth-layout-top.php';
?>
    <form method="POST" action="<?= url('login.php') ?>" class="auth-form">
        <?= csrf_field() ?>
        <input type="hidden" name="return" value="<?= e($return) ?>">
        <div class="auth-field">
            <label for="username">Username or email</label>
            <input type="text" id="username" name="username" value="<?= e($identifier) ?>" autocomplete="username" required autofocus>
        </div>
        <div class="auth-field">
            <label for="password">Password</label>
            <div class="password-wrap">
                <input type="password" id="password" name="password" autocomplete="current-password" required>
                <button type="button" class="toggle-password" aria-label="Show password"><i class="fas fa-eye"></i></button>
            </div>
        </div>
        <button type="submit" class="auth-btn">Login</button>
        <p class="auth-link">Don't have an account? <a href="<?= url('register.php' . ($return !== 'index.php' ? '?return=' . urlencode($return) : '')) ?>">Create one</a></p>
        <p class="auth-link mt-0"><a href="<?= url('index.php') ?>"><i class="fas fa-arrow-left me-1"></i>Back to store</a></p>
    </form>
</main>
<script src="<?= asset('assets/js/auth.js') ?>"></script>
</body>

</html>
