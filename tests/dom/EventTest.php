<?php
declare(strict_types = 1);

namespace w3c\dom;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * EventTest
 *
 * @see Event
 *
 * @internal
 *
 * @todo auto-generated
 */
final class EventTest extends TestCase {
    
    #[Test]
    public function testInterfaceExists(): void {
        $this->assertTrue(interface_exists(Event::class), 'Failed to load interface ' . Event::class . '.');
    }
}