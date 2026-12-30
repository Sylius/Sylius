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

namespace Sylius\Core\PriceHistory\Command;

final class ApplyLowestPriceOnChannelPricings
{
    /** @param array<int> $channelPricingIds */
    public function __construct(public array $channelPricingIds)
    {
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\PriceHistory\Command\ApplyLowestPriceOnChannelPricings::class, false)) {
    class_alias(ApplyLowestPriceOnChannelPricings::class, \Sylius\Bundle\CoreBundle\PriceHistory\Command\ApplyLowestPriceOnChannelPricings::class);
}
