<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/response.php';
require_once __DIR__ . '/../../includes/auth_check.php';
require_once __DIR__ . '/../../includes/csrf.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    json_error('Method not allowed', 405);
}

$auth = auth_check();

try {
    $pdo = db();
    $statement = $pdo->prepare(
        'SELECT u.id, u.name, u.email, u.phone, u.role, b.id AS business_id, b.name AS business_name,
                b.county, b.business_type
         FROM users u
         JOIN businesses b ON b.id = u.business_id
         WHERE u.id = :user_id AND u.business_id = :business_id
         LIMIT 1'
    );
    $statement->execute([
        'user_id' => $auth['id'],
        'business_id' => $auth['business_id'],
    ]);
    $profile = $statement->fetch();

    if (!$profile) {
        json_error('Account not found', 404);
    }

    json_success('Authenticated', [
        'csrf_token' => csrf_token(),
        'user' => [
            'id' => (int) $profile['id'],
            'name' => $profile['name'],
            'email' => $profile['email'],
            'phone' => $profile['phone'],
            'role' => $profile['role'],
        ],
        'business' => [
            'id' => (int) $profile['business_id'],
            'name' => $profile['business_name'],
            'county' => $profile['county'],
            'business_type' => $profile['business_type'],
        ],
    ]);
} catch (Throwable $exception) {
    error_log('Current user error: ' . $exception->getMessage());
    json_error('Unable to load account', 500);
}