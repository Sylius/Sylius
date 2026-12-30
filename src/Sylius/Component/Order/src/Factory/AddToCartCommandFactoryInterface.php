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

use Sylius\Order\Command\AddToCartCommandInterface;
use Sylius\Order\Model\OrderInterface;
use Sylius\Order\Model\OrderItemInterface;

interface AddToCartCommandFactoryInterface
{
    public function createWithCartAndCartItem(OrderInterface $cart, OrderItemInterface $cartItem): AddToCartCommandInterface;
}

if (!interface_exists(\Sylius\Bundle\OrderBundle\Factory\AddToCartCommandFactoryInterface::class, false)) {
    class_alias(AddToCartCommandFactoryInterface::class, \Sylius\Bundle\OrderBundle\Factory\AddToCartCommandFactoryInterface::class);
}
