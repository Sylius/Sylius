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

namespace Sylius\Core\Factory;

use Sylius\Core\Model\ChannelPricingInterface;
use Sylius\Core\Model\ChannelPricingLogEntryInterface;
use Sylius\Resource\Factory\FactoryInterface;

/**
 * @template T of ChannelPricingLogEntryInterface
 *
 * @extends FactoryInterface<T>
 */
interface ChannelPricingLogEntryFactoryInterface extends FactoryInterface
{
    public function create(
        ChannelPricingInterface $channelPricing,
        \DateTimeInterface $loggedAt,
        int $price,
        ?int $originalPrice = null,
    ): ChannelPricingLogEntryInterface;
}

if (!interface_exists(\Sylius\Component\Core\Factory\ChannelPricingLogEntryFactoryInterface::class, false)) {
    class_alias(ChannelPricingLogEntryFactoryInterface::class, \Sylius\Component\Core\Factory\ChannelPricingLogEntryFactoryInterface::class);
}
