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

namespace Sylius\Bundle\ShippingBundle\DependencyInjection\Compiler;

class_exists(\Sylius\Shipping\Symfony\DependencyInjection\Compiler\CompositeShippingMethodEligibilityCheckerPass::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Shipping\Symfony\DependencyInjection\Compiler\CompositeShippingMethodEligibilityCheckerPass" instead. */
    final class CompositeShippingMethodEligibilityCheckerPass extends \Sylius\Shipping\Symfony\DependencyInjection\Compiler\CompositeShippingMethodEligibilityCheckerPass
    {
    }
}
