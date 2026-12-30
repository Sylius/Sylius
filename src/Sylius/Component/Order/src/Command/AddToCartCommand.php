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

namespace Sylius\Order\Command;

use Sylius\Order\Model\OrderInterface;
use Sylius\Order\Model\OrderItemInterface;

final class AddToCartCommand implements AddToCartCommandInterface
{
    public function __construct(private OrderInterface $cart, private OrderItemInterface $cartItem)
    {
    }

    public function getCart(): OrderInterface
    {
        return $this->cart;
    }

    public function getCartItem(): OrderItemInterface
    {
        return $this->cartItem;
    }
}

if (!class_exists(\Sylius\Bundle\OrderBundle\Controller\AddToCartCommand::class, false)) {
    class_alias(AddToCartCommand::class, \Sylius\Bundle\OrderBundle\Controller\AddToCartCommand::class);
}
