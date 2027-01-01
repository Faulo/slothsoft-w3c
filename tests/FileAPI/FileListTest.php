<?php
declare(strict_types = 1);

namespace w3c\FileAPI;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * FileListTest
 *
 * @see FileList
 *
 * @internal
 *
 * @todo auto-generated
 */
final class FileListTest extends TestCase {
    
    #[Test]
    public function testInterfaceExists(): void {
        $this->assertTrue(interface_exists(FileList::class), 'Failed to load interface ' . FileList::class . '.');
    }
}