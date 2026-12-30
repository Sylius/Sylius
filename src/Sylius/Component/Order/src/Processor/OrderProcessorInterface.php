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

namespace Sylius\Order\Processor;

use Sylius\Order\Model\OrderInterface;

interface OrderProcessorInterface
{
    public function process(OrderInterface $order): void;
}

if (!interface_exists(\Sylius\Component\Order\Processor\OrderProcessorInterface::class, false)) {
    class_alias(OrderProcessorInterface::class, \Sylius\Component\Order\Processor\OrderProcessorInterface::class);
}
