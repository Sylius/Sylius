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

interface AdjustmentsAggregatorInterface
{
    /**
     * @param iterable<AdjustmentInterface> $adjustments
     *
     * @return array<string, int>
     *
     * @throws \InvalidArgumentException
     */
    public function aggregate(iterable $adjustments): array;
}

if (!interface_exists(\Sylius\Component\Order\Aggregator\AdjustmentsAggregatorInterface::class, false)) {
    class_alias(AdjustmentsAggregatorInterface::class, \Sylius\Component\Order\Aggregator\AdjustmentsAggregatorInterface::class);
}
