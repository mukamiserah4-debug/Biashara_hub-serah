<?php
declare(strict_types=1);

require_once __DIR__ . '/response.php';

/**
 * Requires the authenticated user to have one of the allowed roles.
 */
function role_check(array $auth, array $allowedRoles): void
{
    if (!in_array($auth['role'], $allowedRoles, true)) {
        json_error('You do not have permission to perform this action', 403);
    }
}

function is_admin_or_owner(array $auth): bool
{
    return in_array($auth['role'], ['admin', 'owner'], true);
}