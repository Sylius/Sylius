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

use Sylius\Core\Model\OrderInterface;

interface OrderAddressesSaverInterface
{
    public function saveAddresses(OrderInterface $order): void;
}

if (!interface_exists(\Sylius\Component\Core\Customer\OrderAddressesSaverInterface::class, false)) {
    class_alias(OrderAddressesSaverInterface::class, \Sylius\Component\Core\Customer\OrderAddressesSaverInterface::class);
}
