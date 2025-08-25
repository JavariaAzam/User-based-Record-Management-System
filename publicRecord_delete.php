<?php
require_once __DIR__ . '/../app_config.php';
require_once __DIR__ . '/../app_db.php';
require_once __DIR__ . '/../app_auth.php';
require_once __DIR__ . '/../app_csrf.php';
require_once __DIR__ . '/../app_flash.php';
require_once __DIR__ . '/../app_helpers.php';

require_login();
csrf_verify();

$id = (int)($_POST['id'] ?? 0);
$me = current_user();

// only delete own record
$pdo = db();
$owner = $pdo->prepare('SELECT user_id FROM records WHERE id=?');
$owner->execute([$id]);
if ((int)($owner->fetch()['user_id'] ?? 0) !== $me['id']) {
    http_response_code(403); exit('Forbidden');
}

$pdo->prepare('DELETE FROM records WHERE id=?')->execute([$id]);
flash('success','Record deleted.');
redirect('/dashboard.php');
