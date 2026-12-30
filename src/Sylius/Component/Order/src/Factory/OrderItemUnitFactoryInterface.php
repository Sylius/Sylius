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

namespace Sylius\Order\Factory;

use Sylius\Order\Model\OrderItemInterface;
use Sylius\Order\Model\OrderItemUnitInterface;
use Sylius\Resource\Factory\FactoryInterface;

/**
 * @template T of OrderItemUnitInterface
 *
 * @extends FactoryInterface<T>
 */
interface OrderItemUnitFactoryInterface extends FactoryInterface
{
    public function createForItem(OrderItemInterface $orderItem): OrderItemUnitInterface;
}

if (!interface_exists(\Sylius\Component\Order\Factory\OrderItemUnitFactoryInterface::class, false)) {
    class_alias(OrderItemUnitFactoryInterface::class, \Sylius\Component\Order\Factory\OrderItemUnitFactoryInterface::class);
}
