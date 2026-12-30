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

namespace Sylius\Order\Modifier;

use Sylius\Order\Model\OrderInterface;
use Sylius\Order\Model\OrderItemInterface;

interface OrderModifierInterface
{
    public function addToOrder(OrderInterface $cart, OrderItemInterface $cartItem): void;

    public function removeFromOrder(OrderInterface $cart, OrderItemInterface $item): void;
}

if (!interface_exists(\Sylius\Component\Order\Modifier\OrderModifierInterface::class, false)) {
    class_alias(OrderModifierInterface::class, \Sylius\Component\Order\Modifier\OrderModifierInterface::class);
}
