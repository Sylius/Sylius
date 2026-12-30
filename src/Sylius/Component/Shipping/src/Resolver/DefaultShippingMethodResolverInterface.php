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

namespace Sylius\Shipping\Resolver;

use Sylius\Shipping\Exception\UnresolvedDefaultShippingMethodException;
use Sylius\Shipping\Model\ShipmentInterface;
use Sylius\Shipping\Model\ShippingMethodInterface;

interface DefaultShippingMethodResolverInterface
{
    /**
     * @throws UnresolvedDefaultShippingMethodException
     */
    public function getDefaultShippingMethod(ShipmentInterface $shipment): ShippingMethodInterface;
}

if (!interface_exists(\Sylius\Component\Shipping\Resolver\DefaultShippingMethodResolverInterface::class, false)) {
    class_alias(DefaultShippingMethodResolverInterface::class, \Sylius\Component\Shipping\Resolver\DefaultShippingMethodResolverInterface::class);
}
