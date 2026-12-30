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

namespace Sylius\Customer\Model;

interface CustomerAwareInterface
{
    public function getCustomer(): ?CustomerInterface;

    public function setCustomer(?CustomerInterface $customer): void;
}

if (!interface_exists(\Sylius\Component\Customer\Model\CustomerAwareInterface::class, false)) {
    class_alias(CustomerAwareInterface::class, \Sylius\Component\Customer\Model\CustomerAwareInterface::class);
}
