<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/response.php';
require_once __DIR__ . '/../../includes/auth_check.php';
require_once __DIR__ . '/../../includes/csrf.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    json_error('Method not allowed', 405);
}

$auth = auth_check();
csrf_require();

try {
    $pdo = db();
    $activity = $pdo->prepare(
        'INSERT INTO activity_log (business_id, user_id, action, entity_type, entity_id, ip_address)
         VALUES (:business_id, :user_id, :action, :entity_type, :entity_id, :ip_address)'
    );
    $activity->execute([
        'business_id' => $auth['business_id'],
        'user_id' => $auth['id'],
        'action' => 'logout',
        'entity_type' => 'user',
        'entity_id' => $auth['id'],
        'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
    ]);
} catch (Throwable $exception) {
    error_log('Logout activity error: ' . $exception->getMessage());
}

$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
}
session_destroy();

json_success('Logout successful');