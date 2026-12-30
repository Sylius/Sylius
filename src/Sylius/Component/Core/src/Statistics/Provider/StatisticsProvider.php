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

namespace Sylius\Core\Statistics\Provider;

use Sylius\Core\Model\ChannelInterface;
use Sylius\Core\Statistics\ValueObject\Statistics;

class StatisticsProvider implements StatisticsProviderInterface
{
    public function __construct(
        private SalesStatisticsProviderInterface $salesProvider,
        private BusinessActivitySummaryProviderInterface $businessActivitySummaryProvider,
    ) {
    }

    public function provide(string $intervalType, \DatePeriod $datePeriod, ChannelInterface $channel): Statistics
    {
        $sales = $this->salesProvider->provide($intervalType, $datePeriod, $channel);
        $businessActivitySummary = $this->businessActivitySummaryProvider->provide($datePeriod, $channel);

        return new Statistics($sales, $businessActivitySummary);
    }
}

if (!class_exists(\Sylius\Component\Core\Statistics\Provider\StatisticsProvider::class, false)) {
    class_alias(StatisticsProvider::class, \Sylius\Component\Core\Statistics\Provider\StatisticsProvider::class);
}
