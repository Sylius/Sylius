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

namespace Sylius\Core\PriceHistory\Logger;

use Sylius\Core\Model\ChannelPricingInterface;

interface PriceChangeLoggerInterface
{
    public function log(ChannelPricingInterface $channelPricing): void;
}

if (!interface_exists(\Sylius\Bundle\CoreBundle\PriceHistory\Logger\PriceChangeLoggerInterface::class, false)) {
    class_alias(PriceChangeLoggerInterface::class, \Sylius\Bundle\CoreBundle\PriceHistory\Logger\PriceChangeLoggerInterface::class);
}
