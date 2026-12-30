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

namespace Sylius\Core\Resolver;

use Sylius\Core\Model\AddressInterface;
use Sylius\Core\Model\OrderInterface;

final class TaxationAddressResolver implements TaxationAddressResolverInterface
{
    public function __construct(private bool $shippingAddressBasedTaxation)
    {
    }

    public function getTaxationAddressFromOrder(OrderInterface $order): ?AddressInterface
    {
        if ($this->shippingAddressBasedTaxation) {
            return $order->getShippingAddress();
        }

        return $order->getBillingAddress();
    }
}

if (!class_exists(\Sylius\Component\Core\Resolver\TaxationAddressResolver::class, false)) {
    class_alias(TaxationAddressResolver::class, \Sylius\Component\Core\Resolver\TaxationAddressResolver::class);
}
