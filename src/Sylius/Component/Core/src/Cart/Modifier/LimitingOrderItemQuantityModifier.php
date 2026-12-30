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

namespace Sylius\Core\Cart\Modifier;

use Sylius\Component\Order\Model\OrderItemInterface;
use Sylius\Component\Order\Modifier\OrderItemQuantityModifierInterface;

final class LimitingOrderItemQuantityModifier implements OrderItemQuantityModifierInterface
{
    public function __construct(private OrderItemQuantityModifierInterface $decoratedOrderItemQuantityModifier, private int $limit)
    {
    }

    public function modify(OrderItemInterface $orderItem, int $targetQuantity): void
    {
        $targetQuantity = min($targetQuantity, $this->limit);

        $this->decoratedOrderItemQuantityModifier->modify($orderItem, $targetQuantity);
    }
}

if (!class_exists(\Sylius\Component\Core\Cart\Modifier\LimitingOrderItemQuantityModifier::class, false)) {
    class_alias(LimitingOrderItemQuantityModifier::class, \Sylius\Component\Core\Cart\Modifier\LimitingOrderItemQuantityModifier::class);
}
