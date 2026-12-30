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

interface SalesProviderInterface
{
    /** @return array<array-key, array{period: \DateTimeInterface, ...}> */
    public function provideForPeriodInChannel(\DatePeriod $period, ChannelInterface $channel): array;
}

if (!interface_exists(\Sylius\Component\Core\Statistics\Provider\SalesProviderInterface::class, false)) {
    class_alias(SalesProviderInterface::class, \Sylius\Component\Core\Statistics\Provider\SalesProviderInterface::class);
}
