<?php
declare(strict_types = 1);

namespace w3c;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * XMLHttpRequestTest
 *
 * @see XMLHttpRequest
 *
 * @internal
 *
 * @todo auto-generated
 */
final class XMLHttpRequestTest extends TestCase {
    
    #[Test]
    public function testInterfaceExists(): void {
        $this->assertTrue(interface_exists(XMLHttpRequest::class), 'Failed to load interface ' . XMLHttpRequest::class . '.');
    }
}