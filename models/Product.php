<?php

namespace models;

use core\Core;

class Product
{
    static protected $tableName = "products";
    public static function getAll()
    {
        $db = Core::getInstance()->db;
        return $db->SelectValuesAt('products');
    }

    public static function getById($id)
    {
        $db = Core::getInstance()->db;
        return $db->Run(
            "SELECT p.*, c.name AS category_name
             FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             WHERE p.id = ?",
            [$id]
        );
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

    public function getUniqueBrands() {
        $db = Core::getInstance()->db;
        $result = $db->Run("SELECT DISTINCT brand FROM products");
        return array_column($result, 'brand');
    }

    public function searchProducts($name, $brand, $categoryId = null) {
        $db = Core::getInstance()->db;
        $query = "SELECT p.*, c.name AS category_name
                  FROM products p
                  LEFT JOIN categories c ON c.id = p.category_id
                  WHERE 1=1";
        $params = [];

        if (!empty($name)) {
            $query .= " AND p.name LIKE ?";
            $params[] = "%" . $name . "%";
        }

        if (!empty($brand)) {
            $query .= " AND p.brand = ?";
            $params[] = $brand;
        }

        if (!empty($categoryId)) {
            $query .= " AND p.category_id = ?";
            $params[] = intval($categoryId);
        }

        $query .= " ORDER BY p.id DESC";
        return $db->Run($query, $params);
    }

    public static function getByCategory(int $categoryId): array
    {
        $db = Core::getInstance()->db;
        return $db->Run(
            "SELECT p.*, c.name AS category_name
             FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             WHERE p.category_id = ?
             ORDER BY p.id DESC",
            [$categoryId]
        );
    }

    public static function getStock(int $id): int
    {
        $rows = self::getById($id);
        return !empty($rows) ? (int)$rows[0]['stock'] : 0;
    }

    public static function decreaseStock(int $id, int $qty): bool
    {
        $db = Core::getInstance()->db;
        return $db->execute(
            "UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?",
            [$qty, $id, $qty]
        ) > 0;
    }

    public static function isInStock(int $id, int $qty = 1): bool
    {
        return self::getStock($id) >= $qty;
    }


    public function DeleteProduct($id)
    {
        Core::getInstance()->db->DELETE("products", ['id' => intval($id)]);
    }
    public static function AddProduct($name, $brand, $price, $description, $feature, $image, $categoryId = null, $stock = 0)
    {
        $data = [
            'name'        => $name,
            'brand'       => $brand,
            'description' => $description,
            'price'       => $price,
            'features'    => $feature,
            'image'       => $image,
            'stock'       => (int)$stock,
        ];
        if ($categoryId !== null) {
            $data['category_id'] = (int)$categoryId;
        }
        \core\Core::getInstance()->db->insert(self::$tableName, $data);
    }

    public static function update($id, $name, $brand, $price, $description, $feature, $image, $categoryId = null, $stock = null)
    {
        $data = [
            'name'        => $name,
            'brand'       => $brand,
            'description' => $description,
            'price'       => $price,
            'features'    => $feature,
            'image'       => $image,
        ];
        if ($categoryId !== null) {
            $data['category_id'] = (int)$categoryId;
        }
        if ($stock !== null) {
            $data['stock'] = (int)$stock;
        }
        \core\Core::getInstance()->db->UPDATE(self::$tableName, $data, ['id' => $id]);
    }

    public static function getByIds(array $ids): array
    {
        if (empty($ids)) {
            return [];
        }
        $ids = array_map('intval', $ids);
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $db = Core::getInstance()->db;
        return $db->Run(
            "SELECT p.*, c.name AS category_name
             FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             WHERE p.id IN ($placeholders)
             ORDER BY FIELD(p.id, $placeholders)",
            array_merge($ids, $ids)
        );
    }
}
?>
