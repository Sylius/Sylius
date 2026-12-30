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
use Sylius\Core\Statistics\ValueObject\BusinessActivitySummary;

interface BusinessActivitySummaryProviderInterface
{
    public function provide(\DatePeriod $datePeriod, ChannelInterface $channel): BusinessActivitySummary;
}

if (!interface_exists(\Sylius\Component\Core\Statistics\Provider\BusinessActivitySummaryProviderInterface::class, false)) {
    class_alias(BusinessActivitySummaryProviderInterface::class, \Sylius\Component\Core\Statistics\Provider\BusinessActivitySummaryProviderInterface::class);
}
