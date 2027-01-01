<?php
declare(strict_types = 1);

namespace w3c\FileAPI;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * FileReaderSyncTest
 *
 * @see FileReaderSync
 *
 * @internal
 *
 * @todo auto-generated
 */
final class FileReaderSyncTest extends TestCase {
    
    #[Test]
    public function testInterfaceExists(): void {
        $this->assertTrue(interface_exists(FileReaderSync::class), 'Failed to load interface ' . FileReaderSync::class . '.');
    }
}