<?php
require_once __DIR__ . '/../app_config.php';
require_once __DIR__ . '/../app_db.php';
require_once __DIR__ . '/../app_auth.php';
require_once __DIR__ . '/../app_csrf.php';
require_once __DIR__ . '/../app_flash.php';
require_once __DIR__ . '/../app_helpers.php';

require_login();
$me = current_user();

$pdo = db();

// POST = update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $id    = (int)($_POST['id'] ?? 0);
    $title = trim($_POST['title'] ?? '');
    $desc  = trim($_POST['description'] ?? '');
    $date  = trim($_POST['rec_date'] ?? '');
    // ensure ownership
    $owner = $pdo->prepare('SELECT user_id FROM records WHERE id=?');
    $owner->execute([$id]);
    $uid = (int)($owner->fetch()['user_id'] ?? 0);
    if ($uid !== $me['id']) { http_response_code(403); exit('Forbidden'); }

    if ($title === '' || $date === '') {
        flash('error','Title and Date are required.');
        redirect('/record_edit.php?id='.$id);
    }

    $stmt = $pdo->prepare('UPDATE records SET title=?, description=?, rec_date=? WHERE id=?');
    $stmt->execute([$title,$desc,$date,$id]);
    flash('success','Record updated.');
    redirect('/dashboard.php');
}

// GET = render form
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM records WHERE id=? AND user_id=?');
$stmt->execute([$id,$me['id']]);
$rec = $stmt->fetch();
if (!$rec) { http_response_code(404); exit('Record not found'); }
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Edit Record</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container py-4" style="max-width:720px">
  <a href="dashboard.php" class="btn btn-link">&larr; Back</a>
  <div class="card">
    <div class="card-header">Edit Record</div>
    <form method="post" class="card-body">
      <?= csrf_field() ?>
      <input type="hidden" name="id" value="<?= (int)$rec['id'] ?>">
      <div class="mb-3">
        <label class="form-label">Title</label>
        <input name="title" class="form-control" value="<?=h($rec['title'])?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" rows="4" class="form-control"><?=h($rec['description'])?></textarea>
      </div>
      <div class="mb-3">
        <label class="form-label">Date</label>
        <input type="date" name="rec_date" class="form-control" value="<?=h($rec['rec_date'])?>" required>
      </div>
      <button class="btn btn-primary">Update</button>
    </form>
  </div>
</div>
</body>
</html>
