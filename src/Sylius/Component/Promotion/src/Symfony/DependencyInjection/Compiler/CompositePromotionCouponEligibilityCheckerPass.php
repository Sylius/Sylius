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

namespace Sylius\Promotion\Symfony\DependencyInjection\Compiler;

use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Reference;

final class CompositePromotionCouponEligibilityCheckerPass implements CompilerPassInterface
{
    public function process(ContainerBuilder $container): void
    {
        if (!$container->has('sylius.checker.promotion_coupon_eligibility')) {
            return;
        }

        $container->getDefinition('sylius.checker.promotion_coupon_eligibility')->setArguments([
            array_map(
                fn ($id) => new Reference($id),
                array_keys($container->findTaggedServiceIds('sylius.promotion_coupon_eligibility_checker')),
            ),
        ]);
    }
}

if (!class_exists(\Sylius\Bundle\PromotionBundle\DependencyInjection\Compiler\CompositePromotionCouponEligibilityCheckerPass::class, false)) {
    class_alias(CompositePromotionCouponEligibilityCheckerPass::class, \Sylius\Bundle\PromotionBundle\DependencyInjection\Compiler\CompositePromotionCouponEligibilityCheckerPass::class);
}
