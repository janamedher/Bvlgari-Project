<?php
require __DIR__ . '/includes/bootstrap.php';

// Logout must be a POST with a valid token, so other sites can't log users out with a link/image.
if (is_post() && csrf_valid()) {
    logout_user();
    session_start();
    flash('success', 'You have been signed out.');
}

redirect('index.php');
