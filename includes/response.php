<?php
declare(strict_types=1);

function json_response(int $status, bool $success, string $message, array $data = []): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('X-Content-Type-Options: nosniff');
    header('Cache-Control: no-store');
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data,
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

function json_success(string $message = 'Success', array $data = [], int $status = 200): void
{
    json_response($status, true, $message, $data);
}

function json_error(string $message = 'An error occurred', int $status = 400, array $data = []): void
{
    json_response($status, false, $message, $data);
}

function read_json_body(): array
{
    $body = file_get_contents('php://input');
    if ($body === false || trim($body) === '') {
        return [];
    }
    $data = json_decode($body, true);
    return is_array($data) ? $data : [];
}