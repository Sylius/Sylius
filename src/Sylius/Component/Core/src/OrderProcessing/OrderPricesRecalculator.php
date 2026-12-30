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
use Sylius\Core\Calculator\ProductVariantPricesCalculatorInterface;
use Sylius\Core\Model\OrderInterface;
use Webmozart\Assert\Assert;

final class OrderPricesRecalculator implements OrderProcessorInterface
{
    public function __construct(private ProductVariantPricesCalculatorInterface $productVariantPricesCalculator)
    {
    }

    public function process(BaseOrderInterface $order): void
    {
        /** @var OrderInterface $order */
        Assert::isInstanceOf($order, OrderInterface::class);

        if (!$order->canBeProcessed()) {
            return;
        }

        $channel = $order->getChannel();

        foreach ($order->getItems() as $item) {
            if ($item->isImmutable()) {
                continue;
            }

            $item->setUnitPrice($this->productVariantPricesCalculator->calculate(
                $item->getVariant(),
                ['channel' => $channel],
            ));

            $item->setOriginalUnitPrice($this->productVariantPricesCalculator->calculateOriginal(
                $item->getVariant(),
                ['channel' => $channel],
            ));
        }
    }
}

if (!class_exists(\Sylius\Component\Core\OrderProcessing\OrderPricesRecalculator::class, false)) {
    class_alias(OrderPricesRecalculator::class, \Sylius\Component\Core\OrderProcessing\OrderPricesRecalculator::class);
}
