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

interface SalesStatisticsProviderInterface
{
    /** @return array<array{period: string, ...}> */
    public function provide(string $intervalType, \DatePeriod $datePeriod, ChannelInterface $channel): array;
}

if (!interface_exists(\Sylius\Component\Core\Statistics\Provider\SalesStatisticsProviderInterface::class, false)) {
    class_alias(SalesStatisticsProviderInterface::class, \Sylius\Component\Core\Statistics\Provider\SalesStatisticsProviderInterface::class);
}
