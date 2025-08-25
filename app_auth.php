<?php
declare(strict_types=1);
require_once __DIR__ . '/app_db.php';
require_once __DIR__ . '/app_helpers.php';

function current_user(): ?array { return $_SESSION['user'] ?? null; }
function require_login(): void { if (!current_user()) redirect('/login.php'); }
function require_admin(): void {
    if (!current_user() || current_user()['role'] !== 'admin') redirect('/login.php');
}

function login_user(array $user): void {
    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id'   => (int)$user['id'],
        'name' => $user['name'],
        'email'=> $user['email'],
        'role' => $user['role']
    ];
}
function logout_user(): void { $_SESSION = []; session_destroy(); }
