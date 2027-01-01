<?php
declare(strict_types = 1);

namespace w3c\dom;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * MouseEventTest
 *
 * @see MouseEvent
 *
 * @internal
 *
 * @todo auto-generated
 */
final class MouseEventTest extends TestCase {
    
    #[Test]
    public function testInterfaceExists(): void {
        $this->assertTrue(interface_exists(MouseEvent::class), 'Failed to load interface ' . MouseEvent::class . '.');
    }
}