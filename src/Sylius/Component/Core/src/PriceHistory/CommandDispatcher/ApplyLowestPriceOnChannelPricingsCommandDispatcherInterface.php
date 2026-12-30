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

namespace Sylius\Core\PriceHistory\CommandDispatcher;

use Sylius\Core\Model\ChannelInterface;

interface ApplyLowestPriceOnChannelPricingsCommandDispatcherInterface
{
    public function applyWithinChannel(ChannelInterface $channel): void;
}

if (!interface_exists(\Sylius\Bundle\CoreBundle\PriceHistory\CommandDispatcher\ApplyLowestPriceOnChannelPricingsCommandDispatcherInterface::class, false)) {
    class_alias(ApplyLowestPriceOnChannelPricingsCommandDispatcherInterface::class, \Sylius\Bundle\CoreBundle\PriceHistory\CommandDispatcher\ApplyLowestPriceOnChannelPricingsCommandDispatcherInterface::class);
}
