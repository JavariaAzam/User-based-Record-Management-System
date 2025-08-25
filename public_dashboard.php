<?php
require_once __DIR__ . '/../app_config.php';
require_once __DIR__ . '/../app_db.php';
require_once __DIR__ . '/../app_auth.php';
require_once __DIR__ . '/../app_csrf.php';
require_once __DIR__ . '/../app_flash.php';
require_once __DIR__ . '/../app_helpers.php';

require_login();
$me = current_user();

// Handle create (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $title = trim($_POST['title'] ?? '');
    $desc  = trim($_POST['description'] ?? '');
    $date  = trim($_POST['rec_date'] ?? '');
    if ($title === '' || $date === '') {
        flash('error','Title and Date are required.');
    } else {
        $stmt = db()->prepare('INSERT INTO records (user_id,title,description,rec_date) VALUES (?,?,?,?)');
        $stmt->execute([$me['id'],$title,$desc,$date]);
        flash('success','Record added.');
    }
    redirect('/dashboard.php');
}

// Pagination (simple)
$page = max(1, (int)($_GET['page'] ?? 1));
$per  = 8;
$off  = ($page-1)*$per;

$pdo = db();
$total = (int)$pdo->prepare('SELECT COUNT(*) FROM records WHERE user_id=?')
                  ->execute([$me['id']]) ?: 0;
$total = (int)$pdo->query("SELECT COUNT(*) FROM records WHERE user_id={$me['id']}")->fetchColumn();

$rows = $pdo->prepare('SELECT * FROM records WHERE user_id=? ORDER BY created_at DESC LIMIT ? OFFSET ?');
$rows->bindValue(1, $me['id'], PDO::PARAM_INT);
$rows->bindValue(2, $per, PDO::PARAM_INT);
$rows->bindValue(3, $off, PDO::PARAM_INT);
$rows->execute();
$records = $rows->fetchAll();
$pages = max(1, (int)ceil($total / $per));
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
  <div class="container">
    <span class="navbar-brand">Record Manager</span>
    <span class="text-white me-3">Hi, <?=h($me['name'])?></span>
    <a class="btn btn-outline-light btn-sm" href="logout.php">Logout</a>
  </div>
</nav>

<div class="container py-4">
  <?php render_flash(); ?>

  <div class="row g-4">
    <div class="col-lg-5">
      <div class="card">
        <div class="card-header">Add New Record</div>
        <form method="post" class="card-body">
          <?= csrf_field() ?>
          <div class="mb-3">
            <label class="form-label">Title</label>
            <input name="title" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" rows="3" class="form-control"></textarea>
          </div>
          <div class="mb-3">
            <label class="form-label">Date</label>
            <input type="date" name="rec_date" class="form-control" required>
          </div>
          <button class="btn btn-primary">Save</button>
        </form>
      </div>
    </div>

    <div class="col-lg-7">
      <div class="card">
        <div class="card-header">Your Records</div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-striped mb-0">
              <thead class="table-light">
                <tr><th>Title</th><th>Date</th><th>Created</th><th style="width:130px">Actions</th></tr>
              </thead>
              <tbody>
                <?php foreach ($records as $r): ?>
                <tr>
                  <td><?=h($r['title'])?></td>
                  <td><?=h($r['rec_date'])?></td>
                  <td><?=h($r['created_at'])?></td>
                  <td>
                    <a class="btn btn-sm btn-secondary" href="record_edit.php?id=<?=$r['id']?>">Edit</a>
                    <form method="post" action="record_delete.php" class="d-inline"
                          onsubmit="return confirm('Delete this record?');">
                      <?= csrf_field() ?>
                      <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                      <button class="btn btn-sm btn-danger">Delete</button>
                    </form>
                  </td>
                </tr>
                <?php endforeach; if (!$records): ?>
                <tr><td colspan="4" class="text-center text-muted py-4">No records yet.</td></tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
        <?php if ($pages > 1): ?>
        <div class="card-footer">
          <nav>
            <ul class="pagination mb-0">
              <?php for ($p=1;$p<=$pages;$p++): ?>
                <li class="page-item <?=$p===$page?'active':''?>">
                  <a class="page-link" href="?page=<?=$p?>"><?=$p?></a>
                </li>
              <?php endfor; ?>
            </ul>
          </nav>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
</body>
</html>
