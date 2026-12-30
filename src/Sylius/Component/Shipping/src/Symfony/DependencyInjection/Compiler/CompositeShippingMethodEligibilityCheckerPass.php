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

namespace Sylius\Shipping\Symfony\DependencyInjection\Compiler;

use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Reference;

final class CompositeShippingMethodEligibilityCheckerPass implements CompilerPassInterface
{
    public function process(ContainerBuilder $container): void
    {
        if (!$container->has('sylius.checker.shipping_method_eligibility')) {
            return;
        }

        $container->getDefinition('sylius.checker.shipping_method_eligibility')->setArguments([
            array_map(
                static fn ($id): Reference => new Reference($id),
                array_keys($container->findTaggedServiceIds('sylius.shipping_method_eligibility_checker')),
            ),
        ]);
    }
}

if (!class_exists(\Sylius\Bundle\ShippingBundle\DependencyInjection\Compiler\CompositeShippingMethodEligibilityCheckerPass::class, false)) {
    class_alias(CompositeShippingMethodEligibilityCheckerPass::class, \Sylius\Bundle\ShippingBundle\DependencyInjection\Compiler\CompositeShippingMethodEligibilityCheckerPass::class);
}
