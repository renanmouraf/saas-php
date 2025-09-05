<?php

namespace App\Utils;

use PDO;

class ActivityLogger
{
    private static PDO $db;

    public static function init(): void
    {
        self::$db = \Database::getInstance();
    }

    public static function log(int $userId, string $action, string $description = '', ?string $ipAddress = null, ?string $userAgent = null): void
    {
        if (!isset(self::$db)) {
            self::init();
        }

        $ipAddress = $ipAddress ?? ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
        $userAgent = $userAgent ?? ($_SERVER['HTTP_USER_AGENT'] ?? '');

        $stmt = self::$db->prepare("
            INSERT INTO activity_log (user_id, action, description, ip_address, user_agent)
            VALUES (?, ?, ?, ?, ?)
        ");

        $stmt->execute([$userId, $action, $description, $ipAddress, $userAgent]);
    }

    public static function getUserActivity(int $userId, int $limit = 50): array
    {
        if (!isset(self::$db)) {
            self::init();
        }

        $stmt = self::$db->prepare("
            SELECT * FROM activity_log
            WHERE user_id = ?
            ORDER BY created_at DESC
            LIMIT ?
        ");

        $stmt->execute([$userId, $limit]);
        return $stmt->fetchAll();
    }

    public static function getRecentActivity(int $limit = 100): array
    {
        if (!isset(self::$db)) {
            self::init();
        }

        $stmt = self::$db->prepare("
            SELECT al.*, u.first_name, u.last_name, u.email
            FROM activity_log al
            LEFT JOIN users u ON al.user_id = u.id
            ORDER BY al.created_at DESC
            LIMIT ?
        ");

        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }
}
