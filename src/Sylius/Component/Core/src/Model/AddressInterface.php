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

namespace Sylius\Core\Model;

use Sylius\Component\Addressing\Model\AddressInterface as BaseAddressInterface;
use Sylius\Component\Customer\Model\CustomerAwareInterface;

interface AddressInterface extends BaseAddressInterface, CustomerAwareInterface
{
}

if (!interface_exists(\Sylius\Component\Core\Model\AddressInterface::class, false)) {
    class_alias(AddressInterface::class, \Sylius\Component\Core\Model\AddressInterface::class);
}
