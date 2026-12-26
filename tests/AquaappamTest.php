<?php
/**
 * Tests for AquaAppam
 */

use PHPUnit\Framework\TestCase;
use Aquaappam\Aquaappam;

class AquaappamTest extends TestCase {
    private Aquaappam $instance;

    protected function setUp(): void {
        $this->instance = new Aquaappam(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Aquaappam::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
