<?php
declare(strict_types = 1);

namespace w3c\dom;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * MutationEventTest
 *
 * @see MutationEvent
 *
 * @internal
 *
 * @todo auto-generated
 */
final class MutationEventTest extends TestCase {
    
    #[Test]
    public function testInterfaceExists(): void {
        $this->assertTrue(interface_exists(MutationEvent::class), 'Failed to load interface ' . MutationEvent::class . '.');
    }
}