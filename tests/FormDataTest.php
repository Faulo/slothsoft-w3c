<?php
declare(strict_types = 1);

namespace w3c;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * FormDataTest
 *
 * @see FormData
 *
 * @internal
 *
 * @todo auto-generated
 */
final class FormDataTest extends TestCase {
    
    #[Test]
    public function testInterfaceExists(): void {
        $this->assertTrue(interface_exists(FormData::class), 'Failed to load interface ' . FormData::class . '.');
    }
}