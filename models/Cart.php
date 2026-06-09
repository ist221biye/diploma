<?php
namespace models;

class Cart
{
    private static string $sessionKey = 'cart';

    /** Returns the cart array: [product_id => qty] */
    public static function getItems(): array
    {
        return $_SESSION[self::$sessionKey] ?? [];
    }

    public static function add(int $productId, int $qty = 1): void
    {
        $cart = self::getItems();
        $cart[$productId] = ($cart[$productId] ?? 0) + $qty;
        $_SESSION[self::$sessionKey] = $cart;
    }

    public static function getQuantity(int $productId): int
    {
        return (int)(self::getItems()[$productId] ?? 0);
    }

    public static function remove(int $productId): void
    {
        $cart = self::getItems();
        unset($cart[$productId]);
        $_SESSION[self::$sessionKey] = $cart;
    }

    public static function update(int $productId, int $qty): void
    {
        if ($qty <= 0) {
            self::remove($productId);
            return;
        }
        $cart = self::getItems();
        $cart[$productId] = $qty;
        $_SESSION[self::$sessionKey] = $cart;
    }

    public static function clear(): void
    {
        $_SESSION[self::$sessionKey] = [];
    }

    /** Total number of individual items (sum of all quantities) */
    public static function count(): int
    {
        return (int)array_sum(self::getItems());
    }

    /** Returns product rows with 'cart_qty' merged in */
    public static function getWithProducts(): array
    {
        $items = self::getItems();
        if (empty($items)) {
            return [];
        }
        $result = [];
        foreach ($items as $productId => $qty) {
            $rows = Product::getById($productId);
            if (!empty($rows)) {
                $product              = $rows[0];
                $product['cart_qty']  = (int)$qty;
                $result[]             = $product;
            }
        }
        return $result;
    }

    public static function total(): float
    {
        $total = 0.0;
        foreach (self::getWithProducts() as $item) {
            $total += (float)$item['price'] * (int)$item['cart_qty'];
        }
        return $total;
    }
}
