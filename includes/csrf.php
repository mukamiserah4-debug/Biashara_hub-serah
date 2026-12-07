<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_validate(?string $token): bool
{
    return is_string($token)
        && isset($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

function csrf_require(): void
{
    $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
    if (!in_array($method, ['POST', 'PUT', 'PATCH', 'DELETE'], true)) {
        return;
    }

    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;
    if (!$token) {
        $input = json_decode(file_get_contents('php://input'), true);
        $token = is_array($input) ? ($input['csrf_token'] ?? null) : null;
    }
    if (!csrf_validate(is_string($token) ? $token : null)) {
        require_once __DIR__ . '/response.php';
        json_error('Invalid or missing CSRF token', 403);
    }
}