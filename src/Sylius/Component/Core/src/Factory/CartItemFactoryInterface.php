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

use Sylius\Core\Model\OrderInterface;
use Sylius\Core\Model\OrderItemInterface;
use Sylius\Core\Model\ProductInterface;
use Sylius\Resource\Factory\FactoryInterface;

/**
 * @template T of OrderItemInterface
 *
 * @extends FactoryInterface<T>
 */
interface CartItemFactoryInterface extends FactoryInterface
{
    public function createForProduct(ProductInterface $product): OrderItemInterface;

    public function createForCart(OrderInterface $order): OrderItemInterface;
}

if (!interface_exists(\Sylius\Component\Core\Factory\CartItemFactoryInterface::class, false)) {
    class_alias(CartItemFactoryInterface::class, \Sylius\Component\Core\Factory\CartItemFactoryInterface::class);
}
