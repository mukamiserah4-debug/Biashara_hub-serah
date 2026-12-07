<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/response.php';

/**
 * Requires an authenticated and active session for protected API endpoints.
 */
function auth_check(): array
{
    if (
        empty($_SESSION['user_id'])
        || empty($_SESSION['business_id'])
        || empty($_SESSION['role'])
    ) {
        json_error('Authentication required', 401);
    }

    return [
        'id' => (int) $_SESSION['user_id'],
        'business_id' => (int) $_SESSION['business_id'],
        'role' => (string) $_SESSION['role'],
        'name' => (string) ($_SESSION['user_name'] ?? ''),
    ];
}