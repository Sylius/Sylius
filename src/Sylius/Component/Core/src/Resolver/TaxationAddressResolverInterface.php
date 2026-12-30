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

interface TaxationAddressResolverInterface
{
    public function getTaxationAddressFromOrder(OrderInterface $order): ?AddressInterface;
}

if (!interface_exists(\Sylius\Component\Core\Resolver\TaxationAddressResolverInterface::class, false)) {
    class_alias(TaxationAddressResolverInterface::class, \Sylius\Component\Core\Resolver\TaxationAddressResolverInterface::class);
}
