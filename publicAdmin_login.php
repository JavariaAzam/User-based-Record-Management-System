<?php
require_once __DIR__ . '/../app_config.php';
require_once __DIR__ . '/../app_db.php';
require_once __DIR__ . '/../app_csrf.php';
require_once __DIR__ . '/../app_flash.php';
require_once __DIR__ . '/../app_helpers.php';
require_once __DIR__ . '/../app_auth.php';

if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrf_verify();
    $email = trim($_POST['email']??'');
    $pass  = $_POST['password']??'';
    $stmt = db()->prepare('SELECT * FROM users WHERE email=? AND role="admin"');
    $stmt->execute([$email]);
    $u = $stmt->fetch();
    if ($u && password_verify($pass,$u['password_hash'])) {
        login_user($u);
        redirect('/admin.php');
    }
    flash('error','Invalid admin credentials.');
    redirect('/admin_login.php');
}
?>
<!doctype html><html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Login</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head><body class="bg-light"><div class="container py-5" style="max-width:520px">
<h3>Admin Login</h3>
<?php require_once __DIR__.'/../app/flash.php'; render_flash(); ?>
<form class="card card-body" method="post">
  <?= csrf_field() ?>
  <input class="form-control mb-3" name="email" type="email" placeholder="Admin Email" required>
  <input class="form-control mb-3" name="password" type="password" placeholder="Password" required>
  <button class="btn btn-dark w-100">Login</button>
</form>
</div></body></html>
