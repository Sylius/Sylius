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

namespace Sylius\Core\Promotion\Applicator;

use Sylius\Component\Order\Factory\AdjustmentFactoryInterface;
use Sylius\Component\Order\Model\OrderItemUnitInterface;
use Sylius\Component\Promotion\Exception\UnsupportedTypeException;
use Sylius\Component\Promotion\Model\PromotionInterface;
use Sylius\Core\Distributor\IntegerDistributorInterface;
use Sylius\Core\Model\AdjustmentInterface;
use Sylius\Core\Model\ChannelInterface;
use Sylius\Core\Model\OrderInterface;
use Sylius\Core\Model\OrderItemInterface;
use Webmozart\Assert\Assert;

final class UnitsPromotionAdjustmentsApplicator implements UnitsPromotionAdjustmentsApplicatorInterface
{
    public function __construct(private AdjustmentFactoryInterface $adjustmentFactory, private IntegerDistributorInterface $distributor)
    {
    }

    /**
     * @throws UnsupportedTypeException
     */
    public function apply(OrderInterface $order, PromotionInterface $promotion, array $adjustmentsAmounts): void
    {
        Assert::eq($order->countItems(), count($adjustmentsAmounts));

        $i = 0;
        foreach ($order->getItems() as $item) {
            $adjustmentAmount = $adjustmentsAmounts[$i++];
            if (0 === $adjustmentAmount) {
                continue;
            }

            $this->applyAdjustmentsOnItemUnits($item, $promotion, $adjustmentAmount, $order->getChannel());
        }
    }

    private function applyAdjustmentsOnItemUnits(
        OrderItemInterface $item,
        PromotionInterface $promotion,
        int $itemPromotionAmount,
        ChannelInterface $channel,
    ): void {
        $splitPromotionAmount = $this->distributor->distribute($itemPromotionAmount, $item->getQuantity());
        sort($splitPromotionAmount, \SORT_NUMERIC);

        $orderUnits = $item->getUnits()->toArray();
        usort($orderUnits, function (OrderItemUnitInterface $a, OrderItemUnitInterface $b): int {
            return $b->getAdjustmentsTotal() <=> $a->getAdjustmentsTotal();
        });

        $variantMinimumPrice = $item->getVariant()->getChannelPricingForChannel($channel)->getMinimumPrice();

        $i = 0;
        foreach ($orderUnits as $unit) {
            $promotionAmount = $splitPromotionAmount[$i++];
            if (0 === $promotionAmount) {
                continue;
            }

            $this->addAdjustment(
                $promotion,
                $unit,
                $this->calculate($unit->getTotal(), $variantMinimumPrice, $promotionAmount),
            );
        }
    }

    private function addAdjustment(PromotionInterface $promotion, OrderItemUnitInterface $unit, int $amount): void
    {
        $adjustment = $this->adjustmentFactory
            ->createWithData(AdjustmentInterface::ORDER_PROMOTION_ADJUSTMENT, $promotion->getName(), $amount)
        ;
        $adjustment->setOriginCode($promotion->getCode());

        $unit->addAdjustment($adjustment);
    }

    private function calculate(int $itemTotal, int $minimumPrice, int $promotionAmount): int
    {
        if ($itemTotal + $promotionAmount <= $minimumPrice) {
            return $minimumPrice - $itemTotal;
        }

        return $promotionAmount;
    }
}

if (!class_exists(\Sylius\Component\Core\Promotion\Applicator\UnitsPromotionAdjustmentsApplicator::class, false)) {
    class_alias(UnitsPromotionAdjustmentsApplicator::class, \Sylius\Component\Core\Promotion\Applicator\UnitsPromotionAdjustmentsApplicator::class);
}
