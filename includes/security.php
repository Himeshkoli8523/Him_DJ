<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!function_exists('e')) {
    function e($value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }
}

if (!function_exists('csrf_validate')) {
    function csrf_validate(): bool
    {
        $token = $_POST['csrf_token'] ?? '';
        $sessionToken = $_SESSION['csrf_token'] ?? '';

        return is_string($token) && is_string($sessionToken) && $token !== '' && hash_equals($sessionToken, $token);
    }
}

if (!function_exists('post_string')) {
    function post_string(string $key, int $maxLen = 255): string
    {
        $value = trim((string) ($_POST[$key] ?? ''));
        if (strlen($value) > $maxLen) {
            $value = substr($value, 0, $maxLen);
        }

        return $value;
    }
}

if (!function_exists('post_int')) {
    function post_int(string $key): ?int
    {
        $raw = $_POST[$key] ?? null;
        if ($raw === null || $raw === '') {
            return null;
        }

        $validated = filter_var($raw, FILTER_VALIDATE_INT);
        if ($validated === false) {
            return null;
        }

        return (int) $validated;
    }
}

if (!function_exists('valid_email')) {
    function valid_email(string $email): bool
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
}

if (!function_exists('valid_role')) {
    function valid_role(string $role): bool
    {
        return in_array($role, ['user', 'admin'], true);
    }
}
