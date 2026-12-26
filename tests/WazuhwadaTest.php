<?php
/**
 * Tests for WazuhWada
 */

use PHPUnit\Framework\TestCase;
use Wazuhwada\Wazuhwada;

class WazuhwadaTest extends TestCase {
    private Wazuhwada $instance;

    protected function setUp(): void {
        $this->instance = new Wazuhwada(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Wazuhwada::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
