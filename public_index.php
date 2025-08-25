<?php
require_once __DIR__ . '/../app_config.php';
require_once __DIR__ . '/../app_auth.php';
$current = current_user();
redirect($current ? '/public_dashboard.php' : '/public_login.php');
