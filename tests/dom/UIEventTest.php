<?php
declare(strict_types = 1);

namespace w3c\dom;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * UIEventTest
 *
 * @see UIEvent
 *
 * @internal
 *
 * @todo auto-generated
 */
final class UIEventTest extends TestCase {
    
    #[Test]
    public function testInterfaceExists(): void {
        $this->assertTrue(interface_exists(UIEvent::class), 'Failed to load interface ' . UIEvent::class . '.');
    }
}