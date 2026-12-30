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

namespace Sylius\Order\Model;

use Sylius\Resource\Model\ResourceInterface;

interface OrderItemUnitInterface extends ResourceInterface, AdjustableInterface
{
    public function getTotal(): int;

    public function getOrderItem(): OrderItemInterface;
}

if (!interface_exists(\Sylius\Component\Order\Model\OrderItemUnitInterface::class, false)) {
    class_alias(OrderItemUnitInterface::class, \Sylius\Component\Order\Model\OrderItemUnitInterface::class);
}
