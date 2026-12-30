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

use Sylius\Shipping\Model\ShippingMethodInterface;
use Sylius\Shipping\Model\ShippingSubjectInterface;

interface ShippingMethodsResolverInterface
{
    /**
     * @return ShippingMethodInterface[]
     */
    public function getSupportedMethods(ShippingSubjectInterface $subject): array;

    public function supports(ShippingSubjectInterface $subject): bool;
}

if (!interface_exists(\Sylius\Component\Shipping\Resolver\ShippingMethodsResolverInterface::class, false)) {
    class_alias(ShippingMethodsResolverInterface::class, \Sylius\Component\Shipping\Resolver\ShippingMethodsResolverInterface::class);
}
