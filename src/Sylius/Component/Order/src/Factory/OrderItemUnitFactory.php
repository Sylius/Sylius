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
use Sylius\Resource\Exception\UnsupportedMethodException;

/**
 * @template T of OrderItemUnitInterface
 *
 * @implements OrderItemUnitFactoryInterface<T>
 */
class OrderItemUnitFactory implements OrderItemUnitFactoryInterface
{
    /**
     * @param class-string $className
     */
    public function __construct(private string $className)
    {
    }

    /**
     * @throws UnsupportedMethodException
     */
    public function createNew(): OrderItemUnitInterface
    {
        throw new UnsupportedMethodException('createNew');
    }

    public function createForItem(OrderItemInterface $orderItem): OrderItemUnitInterface
    {
        return new $this->className($orderItem);
    }
}

if (!class_exists(\Sylius\Component\Order\Factory\OrderItemUnitFactory::class, false)) {
    class_alias(OrderItemUnitFactory::class, \Sylius\Component\Order\Factory\OrderItemUnitFactory::class);
}
