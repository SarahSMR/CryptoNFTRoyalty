<?php
/**
 * Tests for CryptoNFTRoyalty
 */

use PHPUnit\Framework\TestCase;
use Cryptonftroyalty\Cryptonftroyalty;

class CryptonftroyaltyTest extends TestCase {
    private Cryptonftroyalty $instance;

    protected function setUp(): void {
        $this->instance = new Cryptonftroyalty(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Cryptonftroyalty::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
