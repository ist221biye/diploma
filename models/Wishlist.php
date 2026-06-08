<?php
namespace models;

use core\Core;

class Wishlist
{
    protected static string $tableName = 'wishlist';

    public static function add(int $userId, int $productId): void
    {
        $db = Core::getInstance()->db;
        $db->Run(
            "INSERT IGNORE INTO " . self::$tableName . " (user_id, product_id) VALUES (?, ?)",
            [$userId, $productId]
        );
    }

    public static function remove(int $userId, int $productId): void
    {
        $db = Core::getInstance()->db;
        $db->Run(
            "DELETE FROM " . self::$tableName . " WHERE user_id = ? AND product_id = ?",
            [$userId, $productId]
        );
    }

    public static function getByUser(int $userId): array
    {
        $db = Core::getInstance()->db;
        return $db->Run(
            "SELECT p.*, w.created_at AS wishlisted_at, c.name AS category_name
             FROM " . self::$tableName . " w
             JOIN products p ON p.id = w.product_id
             LEFT JOIN categories c ON c.id = p.category_id
             WHERE w.user_id = ?
             ORDER BY w.created_at DESC",
            [$userId]
        );
    }

    public static function isInWishlist(int $userId, int $productId): bool
    {
        $db = Core::getInstance()->db;
        $rows = $db->Run(
            "SELECT 1 FROM " . self::$tableName . " WHERE user_id = ? AND product_id = ? LIMIT 1",
            [$userId, $productId]
        );
        return !empty($rows);
    }

    public static function count(int $userId): int
    {
        $db = Core::getInstance()->db;
        $rows = $db->Run(
            "SELECT COUNT(*) AS cnt FROM " . self::$tableName . " WHERE user_id = ?",
            [$userId]
        );
        return (int)($rows[0]['cnt'] ?? 0);
    }
}
