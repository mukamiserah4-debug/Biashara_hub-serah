<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

/**
 * Mail credentials are environment variables; no password is stored in source.
 */
function mail_config(): array
{
    $localFile = __DIR__ . '/local.php';
    $local = is_file($localFile) ? require $localFile : [];
    if (!is_array($local)) {
        throw new RuntimeException('config/local.php must return an array');
    }

    $value = static function (string $environment, string $key, mixed $default = '') use ($local): mixed {
        $environmentValue = getenv($environment);
        if ($environmentValue !== false && $environmentValue !== '') {
            return $environmentValue;
        }
        return $local[$key] ?? $default;
    };

    $username = (string) $value('MAIL_USERNAME', 'username');
    return [
        'host' => (string) $value('MAIL_HOST', 'host', 'smtp.gmail.com'),
        'port' => (int) $value('MAIL_PORT', 'port', 587),
        'username' => $username,
        'password' => (string) $value('MAIL_PASSWORD', 'password'),
        'from_email' => (string) $value('MAIL_FROM', 'from_email', $username),
        'from_name' => (string) $value('MAIL_FROM_NAME', 'from_name', APP_NAME),
        'encryption' => strtolower((string) $value('MAIL_ENCRYPTION', 'encryption', 'tls')),
        'timeout' => (int) $value('MAIL_TIMEOUT', 'timeout', 20),
    ];
}