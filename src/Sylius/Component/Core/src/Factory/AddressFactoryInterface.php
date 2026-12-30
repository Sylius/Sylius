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

namespace Sylius\Core\Factory;

use Sylius\Core\Model\AddressInterface;
use Sylius\Core\Model\CustomerInterface;
use Sylius\Resource\Factory\FactoryInterface;

/**
 * @template T of AddressInterface
 *
 * @extends FactoryInterface<T>
 */
interface AddressFactoryInterface extends FactoryInterface
{
    public function createForCustomer(CustomerInterface $customer): AddressInterface;
}

if (!interface_exists(\Sylius\Component\Core\Factory\AddressFactoryInterface::class, false)) {
    class_alias(AddressFactoryInterface::class, \Sylius\Component\Core\Factory\AddressFactoryInterface::class);
}
