<?php

declare(strict_types=1);

require_once __DIR__ . '/content.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function all_users(): array
{
    return read_json_file('users.json');
}

function find_user_by_username(string $username): ?array
{
    foreach (all_users() as $user) {
        if (($user['username'] ?? '') === $username) {
            return $user;
        }
    }

    return null;
}

function attempt_login(string $username, string $password): bool
{
    $user = find_user_by_username($username);

    if (!$user) {
        return false;
    }

    $hash = $user['password_hash'] ?? '';

    if (!is_string($hash) || !password_verify($password, $hash)) {
        return false;
    }

    $_SESSION['user'] = [
        'id' => $user['id'] ?? null,
        'username' => $user['username'] ?? '',
        'role' => $user['role'] ?? 'admin',
    ];

    return true;
}

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function is_logged_in(): bool
{
    return current_user() !== null;
}

function require_login(): void
{
    if (!is_logged_in()) {
        header('Location: /admin/login.php');
        exit;
    }
}

function logout_user(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    session_destroy();
}