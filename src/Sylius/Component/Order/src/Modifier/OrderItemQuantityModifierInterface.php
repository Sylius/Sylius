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

use Sylius\Order\Model\OrderItemInterface;

interface OrderItemQuantityModifierInterface
{
    public function modify(OrderItemInterface $orderItem, int $targetQuantity): void;
}

if (!interface_exists(\Sylius\Component\Order\Modifier\OrderItemQuantityModifierInterface::class, false)) {
    class_alias(OrderItemQuantityModifierInterface::class, \Sylius\Component\Order\Modifier\OrderItemQuantityModifierInterface::class);
}
