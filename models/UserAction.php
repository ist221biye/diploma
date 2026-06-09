<?php
namespace models;

use core\Core;

class UserAction
{
    protected static string $tableName = 'user_actions';

    private static array $actionWeights = [
        'view'        => 1,
        'add_to_cart' => 3,
        'purchase'    => 5,
        'wishlist'    => 2,
        'review'      => 2,
    ];

    /**
     * Import missing purchase/wishlist signals from orders and wishlist tables.
     */
    public static function syncUserProfileFromSources(int $userId): void
    {
        if ($userId <= 0) {
            return;
        }

        $db = Core::getInstance()->db;

        $orders = $db->Run(
            "SELECT o.product_id
             FROM orders o
             LEFT JOIN " . self::$tableName . " ua
                ON ua.user_id = o.user_id
               AND ua.product_id = o.product_id
               AND ua.action_type = 'purchase'
             WHERE o.user_id = ? AND ua.id IS NULL",
            [$userId]
        );
        foreach ($orders as $order) {
            self::logForUser($userId, 'purchase', (int)$order['product_id']);
        }

        $wishlist = $db->Run(
            "SELECT w.product_id
             FROM wishlist w
             LEFT JOIN " . self::$tableName . " ua
                ON ua.user_id = w.user_id
               AND ua.product_id = w.product_id
               AND ua.action_type = 'wishlist'
             WHERE w.user_id = ? AND ua.id IS NULL",
            [$userId]
        );
        foreach ($wishlist as $item) {
            self::logForUser($userId, 'wishlist', (int)$item['product_id']);
        }
    }

    private static function logForUser(int $userId, string $actionType, ?int $productId = null): void
    {
        $db = Core::getInstance()->db;
        $db->Run(
            "INSERT INTO " . self::$tableName . " (user_id, session_id, action_type, product_id)
             VALUES (?, '', ?, ?)",
            [$userId, $actionType, $productId]
        );
    }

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
     * Recommend products based on weighted user interests.
     */
    public static function getRecommendedForUser(int $limit = 8): array
    {
        $db = Core::getInstance()->db;
        $userId = $_SESSION['user']['id'] ?? null;
        if ($userId) {
            self::syncUserProfileFromSources((int)$userId);
        }

        $categoryScores = self::buildCategoryScores($userId);
        if (empty($categoryScores)) {
            return $db->Run(
                "SELECT p.*, COUNT(o.id) AS order_count
                 FROM products p
                 LEFT JOIN orders o ON o.product_id = p.id
                 WHERE p.stock > 0
                 GROUP BY p.id
                 ORDER BY order_count DESC, p.id DESC
                 LIMIT ?",
                [$limit]
            );
        }

        $topCats = array_slice(array_keys($categoryScores), 0, 3);
        $purchasedIds = self::getPurchasedProductIds($userId);
        $viewedIds = self::getRecentlyViewed(50);

        $products = self::fetchCategoryProducts($topCats, $purchasedIds, $limit * 2, true);
        if (count($products) < $limit && !empty($viewedIds)) {
            $products = array_merge(
                $products,
                self::fetchCategoryProducts($topCats, $viewedIds, $limit * 2, true)
            );
        }
        if (count($products) < $limit) {
            $products = array_merge(
                $products,
                self::fetchCategoryProducts($topCats, [], $limit * 2, true)
            );
        }

        return self::uniqueProducts(array_slice($products, 0, $limit));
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
        $userId = (int)($_SESSION['user']['id'] ?? 0);
        if ($userId <= 0) {
            return [];
        }

        self::syncUserProfileFromSources($userId);
        $categoryScores = self::buildCategoryScores($userId);
        if (empty($categoryScores)) {
            return [];
        }

        $topCats = array_slice(array_keys($categoryScores), 0, 5);
        $purchasedIds = self::getPurchasedProductIds($userId);
        $candidates = self::fetchCategoryProducts($topCats, $purchasedIds, $limit * 3, true);

        if (count($candidates) < $limit) {
            $viewedIds = self::getRecentlyViewed(100);
            $candidates = self::uniqueProducts(array_merge(
                $candidates,
                self::fetchCategoryProducts($topCats, array_merge($purchasedIds, $viewedIds), $limit * 3, true)
            ));
        }
        if (count($candidates) < $limit) {
            $candidates = self::uniqueProducts(array_merge(
                $candidates,
                self::fetchCategoryProducts($topCats, [], $limit * 3, true)
            ));
        }

        $totalScore = array_sum($categoryScores);
        $result = [];
        foreach ($candidates as $c) {
            $catId = (int)$c['category_id'];
            $catScore = $categoryScores[$catId] ?? 0;
            $c['score'] = round(($catScore / max($totalScore, 1)) * 100);
            $c['reason'] = self::buildReasonText($catId, $catScore, $categoryScores, $c);
            $result[] = $c;
        }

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
        self::syncUserProfileFromSources($userId);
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

    private static function buildCategoryScores(?int $userId): array
    {
        $db = Core::getInstance()->db;
        $rows = [];

        if ($userId) {
            $rows = $db->Run(
                "SELECT p.category_id, ua.action_type, COUNT(*) AS cnt
                 FROM " . self::$tableName . " ua
                 JOIN products p ON p.id = ua.product_id
                 WHERE ua.user_id = ? AND p.category_id IS NOT NULL AND ua.product_id IS NOT NULL
                 GROUP BY p.category_id, ua.action_type",
                [$userId]
            );
        } else {
            $rows = $db->Run(
                "SELECT p.category_id, ua.action_type, COUNT(*) AS cnt
                 FROM " . self::$tableName . " ua
                 JOIN products p ON p.id = ua.product_id
                 WHERE ua.session_id = ? AND p.category_id IS NOT NULL AND ua.product_id IS NOT NULL
                 GROUP BY p.category_id, ua.action_type",
                [session_id()]
            );
        }

        $categoryScores = [];
        foreach ($rows as $r) {
            $catId = (int)$r['category_id'];
            $weight = self::$actionWeights[$r['action_type']] ?? 0;
            $categoryScores[$catId] = ($categoryScores[$catId] ?? 0) + (int)$r['cnt'] * $weight;
        }

        arsort($categoryScores);
        return $categoryScores;
    }

    private static function getPurchasedProductIds(?int $userId): array
    {
        if (!$userId) {
            return [];
        }

        $db = Core::getInstance()->db;
        $rows = $db->Run(
            "SELECT DISTINCT product_id
             FROM " . self::$tableName . "
             WHERE user_id = ? AND action_type = 'purchase' AND product_id IS NOT NULL
             UNION
             SELECT DISTINCT product_id
             FROM orders
             WHERE user_id = ?",
            [$userId, $userId]
        );

        return array_map('intval', array_column($rows, 'product_id'));
    }

    private static function fetchCategoryProducts(array $categoryIds, array $excludeIds, int $limit, bool $inStockOnly = false): array
    {
        if (empty($categoryIds) || $limit <= 0) {
            return [];
        }

        $db = Core::getInstance()->db;
        $catPlaceholders = implode(',', array_fill(0, count($categoryIds), '?'));
        $params = $categoryIds;
        $excludeClause = '';
        if (!empty($excludeIds)) {
            $excludeIds = array_values(array_unique(array_map('intval', $excludeIds)));
            $exclPlaceholders = implode(',', array_fill(0, count($excludeIds), '?'));
            $excludeClause = "AND p.id NOT IN ($exclPlaceholders)";
            $params = array_merge($params, $excludeIds);
        }
        $stockClause = $inStockOnly ? 'AND p.stock > 0' : '';
        $params[] = $limit;

        return $db->Run(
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
             WHERE p.category_id IN ($catPlaceholders) $excludeClause $stockClause
             ORDER BY popularity DESC, p.id DESC
             LIMIT ?",
            $params
        );
    }

    private static function uniqueProducts(array $products): array
    {
        $seen = [];
        $result = [];
        foreach ($products as $product) {
            $id = (int)($product['id'] ?? 0);
            if ($id <= 0 || isset($seen[$id])) {
                continue;
            }
            $seen[$id] = true;
            $result[] = $product;
        }
        return $result;
    }
}
