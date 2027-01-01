<?php
declare(strict_types = 1);

namespace w3c\Internal;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * InterfaceModuleTest
 *
 * @see InterfaceModule
 *
 * @internal
 *
 * @todo auto-generated
 */
final class InterfaceModuleTest extends TestCase {
    
    #[Test]
    public function testClassExists(): void {
        $this->assertTrue(class_exists(InterfaceModule::class), 'Failed to load class ' . InterfaceModule::class . '.');
    }
}