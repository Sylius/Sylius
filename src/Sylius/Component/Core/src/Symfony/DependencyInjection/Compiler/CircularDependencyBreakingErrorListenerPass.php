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

namespace Sylius\Core\Symfony\DependencyInjection\Compiler;

use Sylius\Core\Symfony\EventListener\CircularDependencyBreakingErrorListener;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Definition;
use Symfony\Component\DependencyInjection\Reference;

final class CircularDependencyBreakingErrorListenerPass implements CompilerPassInterface
{
    public function process(ContainerBuilder $container): void
    {
        if (!$container->has('exception_listener')) {
            return;
        }

        $definition = new Definition(CircularDependencyBreakingErrorListener::class);
        $definition->setDecoratedService('exception_listener');
        $definition->addArgument(new Reference(CircularDependencyBreakingErrorListener::class . '.inner'));

        $container->setDefinition(
            CircularDependencyBreakingErrorListener::class,
            $definition,
        );
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\DependencyInjection\Compiler\CircularDependencyBreakingErrorListenerPass::class, false)) {
    class_alias(CircularDependencyBreakingErrorListenerPass::class, \Sylius\Bundle\CoreBundle\DependencyInjection\Compiler\CircularDependencyBreakingErrorListenerPass::class);
}
