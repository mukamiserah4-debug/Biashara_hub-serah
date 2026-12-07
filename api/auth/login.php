<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/response.php';
require_once __DIR__ . '/../../includes/validator.php';
require_once __DIR__ . '/../../includes/csrf.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    json_error('Method not allowed', 405);
}

$input = $_POST;
if ($input === []) {
    $input = read_json_body();
}
$email = required_value($input, 'email');
$password = is_string($input['password'] ?? null) ? $input['password'] : '';

if (!$email || !validate_email($email)) {
    json_error('Enter a valid email address');
}
if ($password === '') {
    json_error('Password is required');
}

try {
    $pdo = db();
    $statement = $pdo->prepare(
        'SELECT u.id, u.business_id, u.name, u.email, u.password_hash, u.role, u.status,
                b.name AS business_name
         FROM users u
         JOIN businesses b ON b.id = u.business_id
         WHERE u.email = :email
         LIMIT 1'
    );
    $statement->execute(['email' => strtolower($email)]);
    $user = $statement->fetch();

    if (!$user || !password_verify($password, $user['password_hash'])) {
        json_error('Invalid email or password', 401);
    }
    if ($user['status'] !== 'active') {
        json_error('This account is inactive', 403);
    }

    session_regenerate_id(true);
    $_SESSION['user_id'] = (int) $user['id'];
    $_SESSION['business_id'] = (int) $user['business_id'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['user_name'] = $user['name'];

    $update = $pdo->prepare('UPDATE users SET last_login_at = NOW() WHERE id = :id');
    $update->execute(['id' => $user['id']]);

    $activity = $pdo->prepare(
        'INSERT INTO activity_log (business_id, user_id, action, entity_type, entity_id, ip_address)
         VALUES (:business_id, :user_id, :action, :entity_type, :entity_id, :ip_address)'
    );
    $activity->execute([
        'business_id' => $user['business_id'],
        'user_id' => $user['id'],
        'action' => 'login',
        'entity_type' => 'user',
        'entity_id' => $user['id'],
        'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
    ]);

    json_success('Login successful', [
        'csrf_token' => csrf_token(),
        'user' => [
            'id' => (int) $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role'],
        ],
        'business' => [
            'id' => (int) $user['business_id'],
            'name' => $user['business_name'],
        ],
    ]);
} catch (Throwable $exception) {
    error_log('Login error: ' . $exception->getMessage());
    json_error('Login could not be completed', 500);
}