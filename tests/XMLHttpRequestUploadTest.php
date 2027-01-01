<?php
declare(strict_types = 1);

namespace w3c;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * XMLHttpRequestUploadTest
 *
 * @see XMLHttpRequestUpload
 *
 * @internal
 *
 * @todo auto-generated
 */
final class XMLHttpRequestUploadTest extends TestCase {
    
    #[Test]
    public function testInterfaceExists(): void {
        $this->assertTrue(interface_exists(XMLHttpRequestUpload::class), 'Failed to load interface ' . XMLHttpRequestUpload::class . '.');
    }
}