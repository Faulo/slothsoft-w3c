<?php
declare(strict_types = 1);

namespace w3c\FileAPI;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * FileTest
 *
 * @see File
 *
 * @internal
 *
 * @todo auto-generated
 */
final class FileTest extends TestCase {
    
    #[Test]
    public function testInterfaceExists(): void {
        $this->assertTrue(interface_exists(File::class), 'Failed to load interface ' . File::class . '.');
    }
}