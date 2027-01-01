<?php
declare(strict_types = 1);

namespace w3c;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * AnonXMLHttpRequestTest
 *
 * @see AnonXMLHttpRequest
 *
 * @internal
 *
 * @todo auto-generated
 */
final class AnonXMLHttpRequestTest extends TestCase {
    
    #[Test]
    public function testInterfaceExists(): void {
        $this->assertTrue(interface_exists(AnonXMLHttpRequest::class), 'Failed to load interface ' . AnonXMLHttpRequest::class . '.');
    }
}