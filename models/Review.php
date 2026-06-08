<?php
namespace models;

use core\Core;

class Review
{
    protected static string $tableName = 'reviews';

    public static function getByProduct(int $productId): array
    {
        $db = Core::getInstance()->db;
        return $db->Run(
            "SELECT r.*, u.firstname, u.lastname, u.login
             FROM " . self::$tableName . " r
             JOIN User u ON u.id = r.user_id
             WHERE r.product_id = ?
             ORDER BY r.created_at DESC",
            [$productId]
        );
    }

    public static function getAverageRating(int $productId): array
    {
        $db = Core::getInstance()->db;
        $rows = $db->Run(
            "SELECT AVG(rating) AS avg_rating, COUNT(*) AS review_count
             FROM " . self::$tableName . "
             WHERE product_id = ?",
            [$productId]
        );
        return $rows[0] ?? ['avg_rating' => 0, 'review_count' => 0];
    }

    public static function create(int $productId, int $userId, int $rating, string $comment): bool
    {
        $rating = max(1, min(5, $rating));
        $db = Core::getInstance()->db;
        try {
            $db->Run(
                "INSERT INTO " . self::$tableName . " (product_id, user_id, rating, comment)
                 VALUES (?, ?, ?, ?)
                 ON DUPLICATE KEY UPDATE rating = VALUES(rating), comment = VALUES(comment), created_at = NOW()",
                [$productId, $userId, $rating, $comment]
            );
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    public static function delete(int $id): void
    {
        Core::getInstance()->db->DELETE(self::$tableName, ['id' => $id]);
    }

    /**
     * Top-rated products.
     */
    public static function getTopRated(int $limit = 10): array
    {
        $db = Core::getInstance()->db;
        return $db->Run(
            "SELECT p.id, p.name, AVG(r.rating) AS avg_rating, COUNT(r.id) AS review_count
             FROM " . self::$tableName . " r
             JOIN products p ON p.id = r.product_id
             GROUP BY r.product_id
             HAVING review_count >= 1
             ORDER BY avg_rating DESC, review_count DESC
             LIMIT ?",
            [$limit]
        );
    }
}
