<?php

declare(strict_types=1);

namespace ByTIC\Common\Tests;

use PHPUnit\Framework\Attributes\DataProvider;

/**
 * Finds classes that no longer match the packages they extend.
 */
class FilesLoadTest extends AbstractTest
{
    /**
     * @dataProvider classes
     */
    #[DataProvider('classes')]
    public function testClassLoads(string $class): void
    {
        self::assertTrue(class_exists($class) || trait_exists($class) || interface_exists($class));
    }

    public static function classes(): iterable
    {
        $root = dirname(__DIR__, 2) . '/src/';
        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS));
        foreach ($files as $file) {
            $name = substr((string) $file, strlen($root), -4);
            if ($file->getExtension() === 'php' && preg_match('#^(\w+/)*[A-Z]\w*$#', $name)) {
                yield $name => ['ByTIC\\Common\\' . strtr($name, '/', '\\')];
            }
        }
    }
}
