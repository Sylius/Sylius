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

namespace Sylius\Core\Checker;

use Sylius\Component\Shipping\Resolver\ShippingMethodsResolverInterface;
use Sylius\Core\Model\OrderInterface;
use Sylius\Core\Model\ShipmentInterface;

final class OrderShippingMethodSelectionRequirementChecker implements OrderShippingMethodSelectionRequirementCheckerInterface
{
    public function __construct(private ShippingMethodsResolverInterface $shippingMethodsResolver)
    {
    }

    public function isShippingMethodSelectionRequired(OrderInterface $order): bool
    {
        if (!$order->isShippingRequired()) {
            return false;
        }

        if (!$order->hasShipments()) {
            return true;
        }

        if (!$order->getChannel()->isSkippingShippingStepAllowed()) {
            return true;
        }

        /** @var ShipmentInterface $shipment */
        foreach ($order->getShipments() as $shipment) {
            if (1 !== count($this->shippingMethodsResolver->getSupportedMethods($shipment))) {
                return true;
            }
        }

        return false;
    }
}

if (!class_exists(\Sylius\Component\Core\Checker\OrderShippingMethodSelectionRequirementChecker::class, false)) {
    class_alias(OrderShippingMethodSelectionRequirementChecker::class, \Sylius\Component\Core\Checker\OrderShippingMethodSelectionRequirementChecker::class);
}
