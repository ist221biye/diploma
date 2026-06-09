<?php
namespace tests;

use PHPUnit\Framework\TestCase;

class ValidationTest extends TestCase
{
    /** Helper – simulates the same escaping used by views */
    private function h(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }

    public function testHtmlspecialcharsEscapesTags(): void
    {
        $this->assertSame('&lt;script&gt;', $this->h('<script>'));
    }

    public function testHtmlspecialcharsEscapesQuotes(): void
    {
        $input = '"><img src=x onerror=alert(1)>';
        $escaped = $this->h($input);
        $this->assertStringNotContainsString('">', $escaped);
    }

    public function testEmailValidation(): void
    {
        $this->assertNotFalse(filter_var('user@example.com', FILTER_VALIDATE_EMAIL));
        $this->assertFalse(filter_var('not-an-email', FILTER_VALIDATE_EMAIL));
    }

    public function testIntvalCastsCorrectly(): void
    {
        $this->assertSame(42, intval('42'));
        $this->assertSame(0, intval('abc'));
        $this->assertSame(0, intval(''));
    }

    public function testCsrfTokenLength(): void
    {
        $token = bin2hex(random_bytes(32));
        $this->assertSame(64, strlen($token));
    }

    public function testOrderStatusInArray(): void
    {
        $allowed = ['new', 'processing', 'shipped', 'delivered', 'cancelled'];
        $this->assertTrue(in_array('new', $allowed, true));
        $this->assertFalse(in_array('hacked', $allowed, true));
    }
}
