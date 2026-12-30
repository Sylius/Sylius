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

use Sylius\Order\Command\AddToCartCommand;
use Sylius\Order\Command\AddToCartCommandInterface;
use Sylius\Order\Model\OrderInterface;
use Sylius\Order\Model\OrderItemInterface;

final class AddToCartCommandFactory implements AddToCartCommandFactoryInterface
{
    public function createWithCartAndCartItem(OrderInterface $cart, OrderItemInterface $cartItem): AddToCartCommandInterface
    {
        return new AddToCartCommand($cart, $cartItem);
    }
}

if (!class_exists(\Sylius\Bundle\OrderBundle\Factory\AddToCartCommandFactory::class, false)) {
    class_alias(AddToCartCommandFactory::class, \Sylius\Bundle\OrderBundle\Factory\AddToCartCommandFactory::class);
}
