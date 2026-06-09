<?php
namespace tests;

use PHPUnit\Framework\TestCase;
use models\Cart;

class CartTest extends TestCase
{
    protected function setUp(): void
    {
        // Ensure session is available for Cart operations
        if (session_status() === PHP_SESSION_NONE) {
            $_SESSION = [];
        }
        Cart::clear();
    }

    public function testAddItem(): void
    {
        Cart::add(1, 2);
        $items = Cart::getItems();
        $this->assertArrayHasKey(1, $items);
        $this->assertSame(2, $items[1]);
    }

    public function testAddSameItemAccumulates(): void
    {
        Cart::add(5, 1);
        Cart::add(5, 3);
        $items = Cart::getItems();
        $this->assertSame(4, $items[5]);
    }

    public function testRemoveItem(): void
    {
        Cart::add(10, 1);
        Cart::remove(10);
        $items = Cart::getItems();
        $this->assertArrayNotHasKey(10, $items);
    }

    public function testUpdateQuantity(): void
    {
        Cart::add(2, 5);
        Cart::update(2, 3);
        $this->assertSame(3, Cart::getItems()[2]);
    }

    public function testUpdateToZeroRemoves(): void
    {
        Cart::add(7, 2);
        Cart::update(7, 0);
        $this->assertArrayNotHasKey(7, Cart::getItems());
    }

    public function testClear(): void
    {
        Cart::add(1, 1);
        Cart::add(2, 2);
        Cart::clear();
        $this->assertEmpty(Cart::getItems());
    }

    public function testCount(): void
    {
        Cart::add(1, 3);
        Cart::add(2, 2);
        $this->assertSame(5, Cart::count());
    }

    public function testCountEmpty(): void
    {
        $this->assertSame(0, Cart::count());
    }
}
