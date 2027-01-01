<?php
declare(strict_types = 1);

namespace w3c;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * XMLHttpRequestEventTargetTest
 *
 * @see XMLHttpRequestEventTarget
 *
 * @internal
 *
 * @todo auto-generated
 */
final class XMLHttpRequestEventTargetTest extends TestCase {
    
    #[Test]
    public function testInterfaceExists(): void {
        $this->assertTrue(interface_exists(XMLHttpRequestEventTarget::class), 'Failed to load interface ' . XMLHttpRequestEventTarget::class . '.');
    }
}