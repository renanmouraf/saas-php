<?php

namespace App\Utils;

use App\Models\User;

class Auth
{
    public static function login(array $user): void
    {
        $_SESSION['user'] = $user;
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['logged_in'] = true;

        // Update last login
        $userModel = new User();
        $userModel->updateLastLogin($user['id']);

        // Log activity
        ActivityLogger::log($user['id'], 'login', 'User logged in');
    }

    public static function logout(): void
    {
        $userId = $_SESSION['user_id'] ?? null;

        if ($userId) {
            ActivityLogger::log($userId, 'logout', 'User logged out');
        }

        session_destroy();
    }

    public static function check(): bool
    {
        return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    }

    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function id(): ?int
    {
        return $_SESSION['user_id'] ?? null;
    }

    public static function hasRole(string $role): bool
    {
        $user = self::user();
        return $user && $user['role'] === $role;
    }

    public static function hasAnyRole(array $roles): bool
    {
        $user = self::user();
        return $user && in_array($user['role'], $roles);
    }

    public static function isAdmin(): bool
    {
        return self::hasRole(ROLE_ADMIN);
    }

    public static function isSubscribed(): bool
    {
        $user = self::user();
        return $user && in_array($user['subscription_status'], ['active', 'trialing']);
    }

    public static function requireAuth(): void
    {
        if (!self::check()) {
            header('Location: ' . APP_URL . '/login');
            exit;
        }
    }

    public static function requireRole(string $role): void
    {
        self::requireAuth();

        if (!self::hasRole($role)) {
            http_response_code(403);
            echo "Access denied. Required role: {$role}";
            exit;
        }
    }

    public static function requireAnyRole(array $roles): void
    {
        self::requireAuth();

        if (!self::hasAnyRole($roles)) {
            http_response_code(403);
            echo "Access denied. Required roles: " . implode(', ', $roles);
            exit;
        }
    }
}
