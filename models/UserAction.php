<?php
namespace models;

use core\Core;

class UserAction
{
    protected static string $tableName = 'user_actions';

    /**
     * Log a user action.
     */
    public static function log(string $actionType, ?int $productId = null, ?string $searchQuery = null, ?array $metadata = null): void
    {
        $db = Core::getInstance()->db;
        $userId = $_SESSION['user']['id'] ?? null;
        $sessionId = session_id();

        $db->Run(
            "INSERT INTO " . self::$tableName . " (user_id, session_id, action_type, product_id, search_query, metadata)
             VALUES (?, ?, ?, ?, ?, ?)",
            [
                $userId,
                $sessionId,
                $actionType,
                $productId,
                $searchQuery ? mb_substr($searchQuery, 0, 255) : null,
                $metadata ? json_encode($metadata, JSON_UNESCAPED_UNICODE) : null,
            ]
        );
    }

    /**
     * Get recently viewed product IDs for a user/session.
     */
    public static function getRecentlyViewed(int $limit = 8): array
    {
        $db = Core::getInstance()->db;
        $userId = $_SESSION['user']['id'] ?? null;

        if ($userId) {
            $rows = $db->Run(
                "SELECT product_id, MAX(created_at) AS last_view FROM " . self::$tableName . "
                 WHERE user_id = ? AND action_type = 'view' AND product_id IS NOT NULL
                 GROUP BY product_id
                 ORDER BY last_view DESC LIMIT ?",
                [$userId, $limit]
            );
        } else {
            $rows = $db->Run(
                "SELECT product_id, MAX(created_at) AS last_view FROM " . self::$tableName . "
                 WHERE session_id = ? AND action_type = 'view' AND product_id IS NOT NULL
                 GROUP BY product_id
                 ORDER BY last_view DESC LIMIT ?",
                [session_id(), $limit]
            );
        }
        return array_column($rows, 'product_id');
    }

    /**
     * Products frequently bought together with $productId.
     */
    public static function getBoughtTogether(int $productId, int $limit = 4): array
    {
        $db = Core::getInstance()->db;
        return $db->Run(
            "SELECT p.*, COUNT(*) AS freq
             FROM orders o1
             JOIN orders o2 ON o2.user_id = o1.user_id AND o2.product_id != o1.product_id
             JOIN products p ON p.id = o2.product_id
             WHERE o1.product_id = ?
             GROUP BY o2.product_id
             ORDER BY freq DESC
             LIMIT ?",
            [$productId, $limit]
        );
    }

    /**
     * Recommend products based on user's viewed categories.
     */
    public static function getRecommendedForUser(int $limit = 8): array
    {
        $db = Core::getInstance()->db;
        $userId = $_SESSION['user']['id'] ?? null;
        $sessionId = session_id();

        $where = $userId ? "ua.user_id = ?" : "ua.session_id = ?";
        $param = $userId ?: $sessionId;

        // Get categories the user has viewed
        $rows = $db->Run(
            "SELECT p.category_id, COUNT(*) AS cnt
             FROM " . self::$tableName . " ua
             JOIN products p ON p.id = ua.product_id
             WHERE {$where} AND ua.action_type = 'view' AND p.category_id IS NOT NULL
             GROUP BY p.category_id
             ORDER BY cnt DESC
             LIMIT 3",
            [$param]
        );

        if (empty($rows)) {
            // Fallback: popular products
            return $db->Run(
                "SELECT p.*, COUNT(o.id) AS order_count
                 FROM products p
                 LEFT JOIN orders o ON o.product_id = p.id
                 GROUP BY p.id
                 ORDER BY order_count DESC, p.id DESC
                 LIMIT ?",
                [$limit]
            );
        }

        $catIds = array_column($rows, 'category_id');
        $viewedIds = self::getRecentlyViewed(50);

        $placeholders = implode(',', array_fill(0, count($catIds), '?'));
        $params = $catIds;

        $excludeClause = '';
        if (!empty($viewedIds)) {
            $excludePlaceholders = implode(',', array_fill(0, count($viewedIds), '?'));
            $excludeClause = "AND p.id NOT IN ({$excludePlaceholders})";
            $params = array_merge($params, $viewedIds);
        }

        $params[] = $limit;

        return $db->Run(
            "SELECT p.*, c.name AS category_name
             FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             WHERE p.category_id IN ({$placeholders}) {$excludeClause}
             ORDER BY RAND()
             LIMIT ?",
            $params
        );
    }

    /**
     * Products from same category (exclude current).
     */
    public static function getSimilar(int $productId, ?int $categoryId, int $limit = 4): array
    {
        if (!$categoryId) return [];
        $db = Core::getInstance()->db;
        return $db->Run(
            "SELECT p.*, c.name AS category_name
             FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             WHERE p.category_id = ? AND p.id != ?
             ORDER BY RAND()
             LIMIT ?",
            [$categoryId, $productId, $limit]
        );
    }

    /**
     * Top products for admin dashboard.
     */
    public static function getTopViewed(int $limit = 10): array
    {
        $db = Core::getInstance()->db;
        return $db->Run(
            "SELECT p.name, p.id, COUNT(*) AS view_count
             FROM " . self::$tableName . " ua
             JOIN products p ON p.id = ua.product_id
             WHERE ua.action_type = 'view'
             GROUP BY ua.product_id
             ORDER BY view_count DESC
             LIMIT ?",
            [$limit]
        );
    }

    /**
     * Daily sales stats for last N days.
     */
    public static function getDailySales(int $days = 30): array
    {
        $db = Core::getInstance()->db;
        return $db->Run(
            "SELECT DATE(order_date) AS day, COUNT(*) AS orders, SUM(quantity) AS items
             FROM orders
             WHERE order_date >= DATE_SUB(CURDATE(), INTERVAL ? DAY)
             GROUP BY DATE(order_date)
             ORDER BY day ASC",
            [$days]
        );
    }

    /**
     * User activity by type (last N days).
     */
    public static function getActivityStats(int $days = 30): array
    {
        $db = Core::getInstance()->db;
        return $db->Run(
            "SELECT action_type, COUNT(*) AS cnt
             FROM " . self::$tableName . "
             WHERE created_at >= DATE_SUB(NOW(), INTERVAL ? DAY)
             GROUP BY action_type
             ORDER BY cnt DESC",
            [$days]
        );
    }

    /**
     * Searches performed recently.
     */
    public static function getRecentSearches(int $limit = 20): array
    {
        $db = Core::getInstance()->db;
        return $db->Run(
            "SELECT search_query, COUNT(*) AS cnt
             FROM " . self::$tableName . "
             WHERE action_type = 'search' AND search_query IS NOT NULL AND search_query != ''
             GROUP BY search_query
             ORDER BY cnt DESC
             LIMIT ?",
            [$limit]
        );
    }

    /**
     * Weighted recommendations: score products by view frequency, cart additions, purchases.
     * Weights: view=1, add_to_cart=3, purchase=5, wishlist=2, review=2
     * Returns product IDs with their category, score, and reason.
     */
    public static function getWeightedRecommendations(int $limit = 12): array
    {
        $db = Core::getInstance()->db;
        $userId = $_SESSION['user']['id'] ?? null;
        if (!$userId) return [];

        $weights = ['view' => 1, 'add_to_cart' => 3, 'purchase' => 5, 'wishlist' => 2, 'review' => 2];

        // Step 1: Build user interest profile — category scores
        $rows = $db->Run(
            "SELECT p.category_id, ua.action_type, COUNT(*) AS cnt
             FROM " . self::$tableName . " ua
             JOIN products p ON p.id = ua.product_id
             WHERE ua.user_id = ? AND p.category_id IS NOT NULL AND ua.product_id IS NOT NULL
             GROUP BY p.category_id, ua.action_type",
            [$userId]
        );

        if (empty($rows)) return [];

        $categoryScores = [];
        foreach ($rows as $r) {
            $catId = (int)$r['category_id'];
            $w = $weights[$r['action_type']] ?? 0;
            $categoryScores[$catId] = ($categoryScores[$catId] ?? 0) + (int)$r['cnt'] * $w;
        }
        arsort($categoryScores);

        // Step 2: Get products user already interacted with (to exclude)
        $interacted = $db->Run(
            "SELECT DISTINCT product_id FROM " . self::$tableName . "
             WHERE user_id = ? AND product_id IS NOT NULL",
            [$userId]
        );
        $excludeIds = array_column($interacted, 'product_id');

        // Step 3: Fetch candidate products from top categories
        $topCats = array_slice(array_keys($categoryScores), 0, 5);
        if (empty($topCats)) return [];

        $catPlaceholders = implode(',', array_fill(0, count($topCats), '?'));
        $params = $topCats;

        $excludeClause = '';
        if (!empty($excludeIds)) {
            $exclPlaceholders = implode(',', array_fill(0, count($excludeIds), '?'));
            $excludeClause = "AND p.id NOT IN ($exclPlaceholders)";
            $params = array_merge($params, $excludeIds);
        }
        $params[] = $limit * 3; // get more, then rank

        $candidates = $db->Run(
            "SELECT p.id, p.name, p.brand, p.price, p.image, p.category_id, p.stock,
                    c.name AS category_name,
                    COALESCE(pop.view_count, 0) AS popularity
             FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             LEFT JOIN (
                 SELECT product_id, COUNT(*) AS view_count
                 FROM " . self::$tableName . "
                 WHERE action_type = 'view'
                 GROUP BY product_id
             ) pop ON pop.product_id = p.id
             WHERE p.category_id IN ($catPlaceholders) $excludeClause
             ORDER BY popularity DESC
             LIMIT ?",
            $params
        );

        // Step 4: Score and annotate each candidate
        $totalScore = array_sum($categoryScores);
        $result = [];
        foreach ($candidates as $c) {
            $catId = (int)$c['category_id'];
            $catScore = $categoryScores[$catId] ?? 0;
            $c['score'] = round(($catScore / max($totalScore, 1)) * 100);
            $c['reason'] = self::buildReasonText($catId, $catScore, $categoryScores, $c);
            $result[] = $c;
        }

        // Sort by score desc, then popularity
        usort($result, function ($a, $b) {
            return ($b['score'] <=> $a['score']) ?: ($b['popularity'] <=> $a['popularity']);
        });

        return array_slice($result, 0, $limit);
    }

    /**
     * Build a human-readable reason for recommendation.
     */
    private static function buildReasonText(int $catId, int $catScore, array $allScores, array $product): string
    {
        $total = array_sum($allScores);
        $pct = $total > 0 ? round(($catScore / $total) * 100) : 0;
        $catName = $product['category_name'] ?? '';

        if ($pct >= 40) {
            return "Ви найчастіше цікавитесь категорією «{$catName}» ({$pct}% ваших дій)";
        } elseif ($pct >= 20) {
            return "Категорія «{$catName}» входить у ваші основні інтереси ({$pct}%)";
        } else {
            return "На основі вашого інтересу до категорії «{$catName}»";
        }
    }

    /**
     * Get user interest profile: category breakdown with action counts.
     * Returns array of categories with view/cart/purchase/wishlist counts.
     */
    public static function getUserInterests(int $userId): array
    {
        $db = Core::getInstance()->db;
        return $db->Run(
            "SELECT c.name AS category_name, c.id AS category_id,
                    SUM(CASE WHEN ua.action_type = 'view' THEN 1 ELSE 0 END) AS views,
                    SUM(CASE WHEN ua.action_type = 'add_to_cart' THEN 1 ELSE 0 END) AS cart_adds,
                    SUM(CASE WHEN ua.action_type = 'purchase' THEN 1 ELSE 0 END) AS purchases,
                    SUM(CASE WHEN ua.action_type = 'wishlist' THEN 1 ELSE 0 END) AS wishlisted,
                    COUNT(*) AS total_actions
             FROM " . self::$tableName . " ua
             JOIN products p ON p.id = ua.product_id
             JOIN categories c ON c.id = p.category_id
             WHERE ua.user_id = ? AND ua.product_id IS NOT NULL
             GROUP BY c.id
             ORDER BY total_actions DESC",
            [$userId]
        );
    }

    /**
     * Summary stats for a specific user.
     */
    public static function getUserSummary(int $userId): array
    {
        $db = Core::getInstance()->db;
        $rows = $db->Run(
            "SELECT
                 COUNT(DISTINCT CASE WHEN action_type = 'view' THEN product_id END) AS unique_views,
                 COUNT(DISTINCT CASE WHEN action_type = 'purchase' THEN product_id END) AS unique_purchases,
                 COUNT(DISTINCT CASE WHEN action_type = 'search' THEN search_query END) AS unique_searches,
                 COUNT(DISTINCT CASE WHEN action_type = 'wishlist' THEN product_id END) AS wishlisted,
                 COUNT(*) AS total_actions,
                 MIN(created_at) AS first_action,
                 MAX(created_at) AS last_action
             FROM " . self::$tableName . "
             WHERE user_id = ?",
            [$userId]
        );
        return $rows[0] ?? [];
    }
}
