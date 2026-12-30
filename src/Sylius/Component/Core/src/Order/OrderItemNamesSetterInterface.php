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

namespace Sylius\Core\Order;

use Sylius\Core\Model\OrderInterface;

interface OrderItemNamesSetterInterface
{
    public function __invoke(OrderInterface $order): void;
}

if (!interface_exists(\Sylius\Component\Core\Order\OrderItemNamesSetterInterface::class, false)) {
    class_alias(OrderItemNamesSetterInterface::class, \Sylius\Component\Core\Order\OrderItemNamesSetterInterface::class);
}
