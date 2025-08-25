<?php
require_once __DIR__ . '/../app_config.php';
require_once __DIR__ . '/../app_db.php';
require_once __DIR__ . '/../app_csrf.php';
require_once __DIR__ . '/../app_flash.php';
require_once __DIR__ . '/../app_helpers.php';
require_once __DIR__ . '/../app_auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $name  = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';

    if ($name === '' || $email === '' || $pass === '') {
        flash('error','All fields are required.'); redirect('/register.php');
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        flash('error','Invalid email.'); redirect('/register.php');
    }

    $pdo = db();
    $stmt = $pdo->prepare('SELECT id FROM users WHERE email=?');
    $stmt->execute([$email]);
    if ($stmt->fetch()) { flash('error','Email already registered.'); redirect('/register.php'); }

    $hash = password_hash($pass, PASSWORD_DEFAULT);
    $pdo->prepare('INSERT INTO users (name,email,password_hash) VALUES (?,?,?)')
        ->execute([$name,$email,$hash]);

    flash('success','Registration successful. Please log in.');
    redirect('/login.php');
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Register</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container py-5" style="max-width:520px">
  <h3 class="mb-3">Create Account</h3>
  <?php require_once __DIR__.'/../app/flash.php'; render_flash(); ?>
  <form method="post" class="card card-body">
    <?= csrf_field() ?>
    <div class="mb-3">
      <label class="form-label">Name</label>
      <input name="name" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Email</label>
      <input name="email" type="email" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Password</label>
      <input name="password" type="password" class="form-control" minlength="6" required>
    </div>
    <button class="btn btn-primary w-100">Sign Up</button>
    <p class="mt-3 mb-0 text-center"><a href="login.php">Already have an account? Login</a></p>
  </form>
</div>
</body>
</html>
