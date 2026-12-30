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
use Sylius\Shipping\Repository\ShippingMethodRepositoryInterface;
use Webmozart\Assert\Assert;

final class DefaultShippingMethodResolver implements DefaultShippingMethodResolverInterface
{
    public function __construct(private ShippingMethodRepositoryInterface $shippingMethodRepository)
    {
    }

    public function getDefaultShippingMethod(ShipmentInterface $shipment): ShippingMethodInterface
    {
        $shippingMethods = $this->shippingMethodRepository->findBy(['enabled' => true]);
        if (empty($shippingMethods)) {
            throw new UnresolvedDefaultShippingMethodException();
        }
        $shippingMethod = $shippingMethods[0];
        Assert::isInstanceOf($shippingMethod, ShippingMethodInterface::class);

        return $shippingMethod;
    }
}

if (!class_exists(\Sylius\Component\Shipping\Resolver\DefaultShippingMethodResolver::class, false)) {
    class_alias(DefaultShippingMethodResolver::class, \Sylius\Component\Shipping\Resolver\DefaultShippingMethodResolver::class);
}
