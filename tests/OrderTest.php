<?php
namespace tests;

use PHPUnit\Framework\TestCase;
use models\Order;

class OrderTest extends TestCase
{
    public function testAllowedStatusesContainsExpected(): void
    {
        $expected = ['new', 'processing', 'shipped', 'delivered', 'cancelled'];
        $this->assertSame($expected, Order::ALLOWED_STATUSES);
    }

    public function testAllowedStatusesHasFiveEntries(): void
    {
        $this->assertCount(5, Order::ALLOWED_STATUSES);
    }

    public function testStatusNewIsFirst(): void
    {
        $this->assertSame('new', Order::ALLOWED_STATUSES[0]);
    }

    public function testStatusCancelledIsLast(): void
    {
        $this->assertSame('cancelled', Order::ALLOWED_STATUSES[count(Order::ALLOWED_STATUSES) - 1]);
    }
}
