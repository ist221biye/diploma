<?php
namespace models;

use core\Core;
class Order
{
    static protected $tableName = "orders";

    public const ALLOWED_STATUSES = ['new', 'processing', 'shipped', 'delivered', 'cancelled'];

    public static function getAll()
    {
        $db = Core::getInstance()->db;
        return $db->SelectValuesAt('orders');
    }

    public static function getById($id)
    {
        $db = Core::getInstance()->db;
        return $db->SelectValuesAt('orders', '*', ['id' => $id]);
    }

    public static function countAll(): int
    {
        $db   = Core::getInstance()->db;
        $rows = $db->Run("SELECT COUNT(*) AS cnt FROM " . self::$tableName);
        return isset($rows[0]['cnt']) ? (int)$rows[0]['cnt'] : 0;
    }

    public static function getPage(int $page, int $perPage): array
    {
        $offset = ($page - 1) * $perPage;
        $db     = Core::getInstance()->db;
        return $db->Run(
            "SELECT * FROM " . self::$tableName . " ORDER BY id DESC LIMIT ? OFFSET ?",
            [$perPage, $offset]
        );
    }

    public static function getByUserId(int $userId): array
    {
        $db = Core::getInstance()->db;
        return $db->Run(
            "SELECT o.id, o.product_id, o.quantity, o.order_date, o.status,
                    p.name  AS product_name,
                    p.price AS product_price,
                    p.image AS product_image,
                    p.brand AS product_brand
             FROM orders o
             LEFT JOIN products p ON p.id = o.product_id
             WHERE o.user_id = ?
             ORDER BY o.id DESC",
            [$userId]
        );
    }

    public static function AddOrder($product_id, $user_id, $quantity)
    {
        \core\Core::getInstance()->db->insert(
            self::$tableName, [
                'product_id' => $product_id,
                'user_id'    => $user_id,
                'quantity'   => $quantity,
                'status'     => 'new'
            ]
        );
    }

    public static function updateStatus(int $id, string $status): void
    {
        if (!in_array($status, self::ALLOWED_STATUSES, true)) {
            return;
        }
        \core\Core::getInstance()->db->UPDATE(self::$tableName, ['status' => $status], ['id' => $id]);
    }

    public function update(int $id, array $data): void
    {
        \core\Core::getInstance()->db->UPDATE(
            self::$tableName,
            [
                'product_id' => intval($data['product_id'] ?? 0),
                'user_id'    => intval($data['user_id'] ?? 0),
                'order_date' => $data['order_date'] ?? '',
                'quantity'   => max(1, intval($data['quantity'] ?? 1)),
            ],
            ['id' => $id]
        );
    }

    public function DeleteOrder(int $id): void
    {
        \core\Core::getInstance()->db->DELETE(self::$tableName, ['id' => $id]);
    }
}