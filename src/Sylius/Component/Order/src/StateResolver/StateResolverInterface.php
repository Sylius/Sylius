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

namespace Sylius\Order\StateResolver;

use Sylius\Order\Model\OrderInterface;

interface StateResolverInterface
{
    public function resolve(OrderInterface $order): void;
}

if (!interface_exists(\Sylius\Component\Order\StateResolver\StateResolverInterface::class, false)) {
    class_alias(StateResolverInterface::class, \Sylius\Component\Order\StateResolver\StateResolverInterface::class);
}
