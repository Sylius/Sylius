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

namespace Sylius\Core\OrderProcessing;

use Sylius\Component\Order\Model\OrderInterface;
use Sylius\Component\Order\Processor\OrderProcessorInterface;

final class OrderAdjustmentsClearer implements OrderProcessorInterface
{
    /** @param string[] $adjustmentsToRemove */
    public function __construct(private array $adjustmentsToRemove)
    {
    }

    public function process(OrderInterface $order): void
    {
        if (!$order->canBeProcessed()) {
            return;
        }

        foreach ($this->adjustmentsToRemove as $type) {
            $order->removeAdjustmentsRecursively($type);
        }
    }
}

if (!class_exists(\Sylius\Component\Core\OrderProcessing\OrderAdjustmentsClearer::class, false)) {
    class_alias(OrderAdjustmentsClearer::class, \Sylius\Component\Core\OrderProcessing\OrderAdjustmentsClearer::class);
}
