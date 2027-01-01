<?php
declare(strict_types = 1);

namespace w3c\dom;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * EventTargetTest
 *
 * @see EventTarget
 *
 * @internal
 *
 * @todo auto-generated
 */
final class EventTargetTest extends TestCase {
    
    #[Test]
    public function testInterfaceExists(): void {
        $this->assertTrue(interface_exists(EventTarget::class), 'Failed to load interface ' . EventTarget::class . '.');
    }
}