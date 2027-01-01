<?php
declare(strict_types = 1);

namespace w3c\FileAPI;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * FileReaderTest
 *
 * @see FileReader
 *
 * @internal
 *
 * @todo auto-generated
 */
final class FileReaderTest extends TestCase {
    
    #[Test]
    public function testInterfaceExists(): void {
        $this->assertTrue(interface_exists(FileReader::class), 'Failed to load interface ' . FileReader::class . '.');
    }
}