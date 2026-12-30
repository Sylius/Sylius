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

namespace Sylius\Order\Aggregator;

use Sylius\Order\Model\AdjustmentInterface;
use Webmozart\Assert\Assert;

final class AdjustmentsByLabelAggregator implements AdjustmentsAggregatorInterface
{
    public function aggregate(iterable $adjustments): array
    {
        $aggregatedAdjustments = [];
        foreach ($adjustments as $adjustment) {
            Assert::isInstanceOf($adjustment, AdjustmentInterface::class);

            if (!isset($aggregatedAdjustments[$adjustment->getLabel()])) {
                $aggregatedAdjustments[$adjustment->getLabel()] = 0;
            }

            $aggregatedAdjustments[$adjustment->getLabel()] += $adjustment->getAmount();
        }

        return $aggregatedAdjustments;
    }
}

if (!class_exists(\Sylius\Component\Order\Aggregator\AdjustmentsByLabelAggregator::class, false)) {
    class_alias(AdjustmentsByLabelAggregator::class, \Sylius\Component\Order\Aggregator\AdjustmentsByLabelAggregator::class);
}
