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

namespace Sylius\Core\Promotion\Modifier;

use Sylius\Core\Model\OrderInterface;

interface OrderPromotionsUsageModifierInterface
{
    public function increment(OrderInterface $order): void;

    public function decrement(OrderInterface $order): void;
}

if (!interface_exists(\Sylius\Component\Core\Promotion\Modifier\OrderPromotionsUsageModifierInterface::class, false)) {
    class_alias(OrderPromotionsUsageModifierInterface::class, \Sylius\Component\Core\Promotion\Modifier\OrderPromotionsUsageModifierInterface::class);
}
