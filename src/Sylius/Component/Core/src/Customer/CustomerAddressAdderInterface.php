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

namespace Sylius\Core\Customer;

use Sylius\Core\Model\AddressInterface;
use Sylius\Core\Model\CustomerInterface;

interface CustomerAddressAdderInterface
{
    public function add(CustomerInterface $customer, AddressInterface $address): void;
}

if (!interface_exists(\Sylius\Component\Core\Customer\CustomerAddressAdderInterface::class, false)) {
    class_alias(CustomerAddressAdderInterface::class, \Sylius\Component\Core\Customer\CustomerAddressAdderInterface::class);
}
