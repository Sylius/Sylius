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

use Sylius\Component\Order\Model\OrderInterface as BaseOrderInterface;
use Sylius\Component\Order\Processor\OrderProcessorInterface;
use Sylius\Component\Promotion\Processor\PromotionProcessorInterface;
use Sylius\Core\Model\OrderInterface;
use Webmozart\Assert\Assert;

final class OrderPromotionProcessor implements OrderProcessorInterface
{
    public function __construct(private PromotionProcessorInterface $promotionProcessor)
    {
    }

    public function process(BaseOrderInterface $order): void
    {
        /** @var OrderInterface $order */
        Assert::isInstanceOf($order, OrderInterface::class);

        if (!$order->canBeProcessed()) {
            return;
        }

        $this->promotionProcessor->process($order);
    }
}

if (!class_exists(\Sylius\Component\Core\OrderProcessing\OrderPromotionProcessor::class, false)) {
    class_alias(OrderPromotionProcessor::class, \Sylius\Component\Core\OrderProcessing\OrderPromotionProcessor::class);
}
