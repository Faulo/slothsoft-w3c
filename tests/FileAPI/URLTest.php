<?php
declare(strict_types = 1);

namespace w3c\FileAPI;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * URLTest
 *
 * @see URL
 *
 * @internal
 *
 * @todo auto-generated
 */
final class URLTest extends TestCase {
    
    #[Test]
    public function testInterfaceExists(): void {
        $this->assertTrue(interface_exists(URL::class), 'Failed to load interface ' . URL::class . '.');
    }
}