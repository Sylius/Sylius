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

namespace Sylius\Core\Statistics\Provider\OrdersTotals;

use Sylius\Core\Model\ChannelInterface;
use Sylius\Core\Model\OrderInterface;
use Sylius\Core\Repository\OrderRepositoryInterface;

final class DayBasedOrdersTotalProvider implements OrdersTotalsProviderInterface
{
    /** @param OrderRepositoryInterface<OrderInterface> $orderRepository */
    public function __construct(private OrderRepositoryInterface $orderRepository)
    {
    }

    /** @return array<array-key, array{period: \DateTimeInterface, total: int}> */
    public function provideForPeriodInChannel(\DatePeriod $period, ChannelInterface $channel): array
    {
        /** @param array<array-key, array{total: string|int, year: int, month: int, day: int}> $totals */
        $totals = $this->orderRepository->getGroupedTotalPaidSalesForChannelInPeriod(
            $channel,
            $period->getStartDate(),
            $period->getEndDate(),
            [
                'year' => 'YEAR(o.checkoutCompletedAt) AS year',
                'month' => 'MONTH(o.checkoutCompletedAt) AS month',
                'day' => 'DAY(o.checkoutCompletedAt) AS day',
            ],
        );

        $result = [];
        foreach ($period as $date) {
            $result[] = [
                'period' => $date,
                'total' => $this->getTotalForDate($totals, $date),
            ];
        }

        return $result;
    }

    /** @param array<array{total: string|int, year: int, month: int, day: int}> $totals */
    private function getTotalForDate(array $totals, \DateTimeInterface $date): int
    {
        $formattedPeriodDate = $date->format('Y-n-j');

        foreach ($totals as $entry) {
            if ($formattedPeriodDate === $entry['year'] . '-' . $entry['month'] . '-' . $entry['day']) {
                return (int) $entry['total'];
            }
        }

        return 0;
    }
}

if (!class_exists(\Sylius\Component\Core\Statistics\Provider\OrdersTotals\DayBasedOrdersTotalProvider::class, false)) {
    class_alias(DayBasedOrdersTotalProvider::class, \Sylius\Component\Core\Statistics\Provider\OrdersTotals\DayBasedOrdersTotalProvider::class);
}
