<?php
session_start();
include 'db.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $username = trim($_POST['username']);
  $email = trim($_POST['email']);
  $password = $_POST['password'];
  $confirm = $_POST['password_confirm'];

  if (strlen($username) < 3) {
    $errors[] = "Username must be at least 3 characters.";
  }

  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Invalid email address.";
  }

  if (strlen($password) < 6) {
    $errors[] = "Password must be at least 6 characters.";
  }

  if ($password !== $confirm) {
    $errors[] = "Passwords do not match.";
  }

  if (empty($errors)) {
    $check = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
    $check->bind_param("ss", $username, $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
      $errors[] = "Username or email already exists.";
    } else {
      $hash = password_hash($password, PASSWORD_DEFAULT);
      $insert = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
      $insert->bind_param("sss", $username, $email, $hash);

      if ($insert->execute()) {
        $_SESSION['success'] = "Account created successfully. Please login.";
        header("Location: login.php");
        exit;
      } else {
        $errors[] = "Something went wrong, try again.";
      }
    }
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register - Bvlgari</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>

<body class="auth-page">

  <div class="auth-card">
    <h2 class="auth-title">Create Account</h2>

    <?php if (!empty($errors)): ?>
      <div class="auth-error">
        <?php foreach ($errors as $error): ?>
          <p>⚠ <?= htmlspecialchars($error) ?></p>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="register.php" class="auth-form">
      <div class="auth-field">
        <label>Username</label>
        <input type="text" name="username" required>
      </div>
      <div class="auth-field">
        <label>Email</label>
        <input type="email" name="email" required>
      </div>
      <div class="auth-field">
        <label>Password</label>
        <input type="password" name="password" required>
      </div>
      <div class="auth-field">
        <label>Confirm Password</label>
        <input type="password" name="password_confirm" required>
      </div>
      <button type="submit" class="auth-btn">Register</button>
      <p class="auth-link">Already have an account? <a href="login.php">Login</a></p>
    </form>
  </div>

  <script src="app.js"></script>
</body>

</html>