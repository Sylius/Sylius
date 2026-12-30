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

namespace Sylius\Abstraction\LegacyNames\DependencyInjection\Compiler;

use Sylius\Abstraction\LegacyNames\LegacyNames;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;

/**
 * Autoconfigures the attributes with their former names.
 *
 * @internal
 */
final class LegacyAttributesPass implements CompilerPassInterface
{
    public function process(ContainerBuilder $container): void
    {
        // BC layer for symfony/dependency-injection < 7.3
        $configurators = method_exists($container, 'getAttributeAutoconfigurators')
            ? $container->getAttributeAutoconfigurators()
            : array_map(static fn (callable $configurator): array => [$configurator], $container->getAutoconfiguredAttributes())
        ;

        foreach (LegacyNames::all($container) as $legacyName => $name) {
            /** @var class-string $legacyName */
            $legacyConfigurators = $configurators[$legacyName] ?? [];

            foreach ($configurators[$name] ?? [] as $configurator) {
                if (!in_array($configurator, $legacyConfigurators, true)) {
                    $container->registerAttributeForAutoconfiguration($legacyName, $configurator);
                }
            }
        }
    }
}
