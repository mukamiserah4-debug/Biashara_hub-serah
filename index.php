<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';

$target = !empty($_SESSION['user_id'])
    ? APP_BASE_URL . '/public/dashboard.html'
    : APP_BASE_URL . '/public/login.html';

header('Location: ' . $target, true, 302);
exit;