<?php
require_once __DIR__ . '/config.php';

session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
]);
session_start();

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function token(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function verify_token(): void
{
    if (!is_string($_POST['csrf'] ?? null) || !hash_equals(token(), $_POST['csrf'])) {
        http_response_code(403);
        exit('Forbidden Action');
    }
}

function field(string $key): string
{
    return is_string($_POST[$key] ?? null) ? $_POST[$key] : '';
}

function require_user(?int $role = null, string $prefix = ''): void
{
    if (!isset($_SESSION['user_id'], $_SESSION['role_id'])) {
        header('Location: ' . $prefix . 'login.php');
        exit;
    }
    if ($role !== null && (int) $_SESSION['role_id'] !== $role) {
        http_response_code(403);
        exit('Forbidden Action');
    }
}
