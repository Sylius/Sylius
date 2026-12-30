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

namespace Sylius\Core\Inventory\Checker;

use Sylius\Core\Model\OrderItemInterface;

interface OrderItemAvailabilityCheckerInterface
{
    public function isReservedStockSufficient(OrderItemInterface $orderItem): bool;
}

if (!interface_exists(\Sylius\Component\Core\Inventory\Checker\OrderItemAvailabilityCheckerInterface::class, false)) {
    class_alias(OrderItemAvailabilityCheckerInterface::class, \Sylius\Component\Core\Inventory\Checker\OrderItemAvailabilityCheckerInterface::class);
}
