<?php
declare(strict_types=1);

function clean_input(mixed $value): mixed
{
    if (is_string($value)) {
        return trim(strip_tags($value));
    }
    return $value;
}

function required_value(array $input, string $key): ?string
{
    if (!array_key_exists($key, $input)) {
        return null;
    }
    $value = clean_input($input[$key]);
    return is_string($value) && $value !== '' ? $value : null;
}

function validate_email(string $email): bool
{
    return filter_var(trim($email), FILTER_VALIDATE_EMAIL) !== false;
}

function validate_kenyan_phone(string $phone): bool
{
    return preg_match('/^(?:\+254|254|0)(?:7\d{8}|1\d{8})$/', trim($phone)) === 1;
}

function validate_positive_decimal(mixed $value): bool
{
    return is_numeric($value) && (float) $value >= 0;
}

function validate_positive_int(mixed $value): bool
{
    return filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]) !== false;
}

function validate_enum(mixed $value, array $allowed): bool
{
    return is_string($value) && in_array($value, $allowed, true);
}

function escape_html(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}