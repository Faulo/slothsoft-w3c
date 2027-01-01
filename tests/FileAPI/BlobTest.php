<?php
declare(strict_types = 1);

namespace w3c\FileAPI;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * BlobTest
 *
 * @see Blob
 *
 * @internal
 *
 * @todo auto-generated
 */
final class BlobTest extends TestCase {
    
    #[Test]
    public function testInterfaceExists(): void {
        $this->assertTrue(interface_exists(Blob::class), 'Failed to load interface ' . Blob::class . '.');
    }
}