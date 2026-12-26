<?php
/**
 * Tests for SnykSambar
 */

use PHPUnit\Framework\TestCase;
use Snyksambar\Snyksambar;

class SnyksambarTest extends TestCase {
    private Snyksambar $instance;

    protected function setUp(): void {
        $this->instance = new Snyksambar(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Snyksambar::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
