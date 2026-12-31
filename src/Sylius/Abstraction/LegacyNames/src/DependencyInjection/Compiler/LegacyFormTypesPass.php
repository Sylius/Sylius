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

use Sylius\Abstraction\LegacyNames\Form\LegacyFormExtension;
use Sylius\Abstraction\LegacyNames\LegacyNames;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Reference;

/**
 * Finds the form types, and applies their extensions, with their former names.
 *
 * @internal
 */
final class LegacyFormTypesPass implements CompilerPassInterface
{
    public function process(ContainerBuilder $container): void
    {
        if (!$container->hasDefinition('form.registry') || !$container->hasDefinition('form.extension')) {
            return;
        }

        $container
            ->register('sylius.form.extension.legacy_names', LegacyFormExtension::class)
            ->setArguments([new Reference('form.extension'), LegacyNames::all($container)])
        ;

        $registry = $container->getDefinition('form.registry');
        /** @var array<int, mixed> $extensions */
        $extensions = $registry->getArgument(0);
        $registry->replaceArgument(0, [...$extensions, new Reference('sylius.form.extension.legacy_names')]);
    }
}
