<?php
declare(strict_types = 1);

namespace w3c\dom;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * DocumentEventTest
 *
 * @see DocumentEvent
 *
 * @internal
 *
 * @todo auto-generated
 */
final class DocumentEventTest extends TestCase {
    
    #[Test]
    public function testInterfaceExists(): void {
        $this->assertTrue(interface_exists(DocumentEvent::class), 'Failed to load interface ' . DocumentEvent::class . '.');
    }
}