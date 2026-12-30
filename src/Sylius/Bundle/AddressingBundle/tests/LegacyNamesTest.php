<?php

/*
 * This file is part of the Sylius package.
 *
 * (c) Sylius Sp. z o.o.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

declare(strict_types=1);

namespace Tests\Sylius\Bundle\AddressingBundle;

use Composer\Autoload\ClassLoader;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Sylius\Addressing\Symfony\SyliusAddressingBundle;

#[CoversNothing]
final class LegacyNamesTest extends TestCase
{
    /**
     * @param class-string $legacyName
     * @param class-string $name
     */
    #[Test]
    #[DataProvider('provideNames')]
    public function it_keeps_the_former_names(string $legacyName, string $name): void
    {
        self::assertTrue($this->hasStub($legacyName));
        self::assertSame($name, (new \ReflectionClass($legacyName))->getName());
    }

    /** @return iterable<string, array{string, string}> */
    public static function provideNames(): iterable
    {
        /** @var array<string, string> $names */
        $names = require (new SyliusAddressingBundle())->getPath() . '/Resources/config/legacy_names.php';

        foreach ($names as $legacyName => $name) {
            yield $legacyName => [$legacyName, $name];
        }
    }

    /** The alias may already exist, because of another class that has loaded the new name */
    private function hasStub(string $legacyName): bool
    {
        foreach (ClassLoader::getRegisteredLoaders() as $loader) {
            if (false !== $loader->findFile($legacyName)) {
                return true;
            }
        }

        return false;
    }
}
