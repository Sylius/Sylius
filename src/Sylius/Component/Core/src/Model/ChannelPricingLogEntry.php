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

namespace Sylius\Core\Model;

class ChannelPricingLogEntry implements ChannelPricingLogEntryInterface
{
    /** @var mixed|null */
    protected $id;

    public function __construct(
        protected ChannelPricingInterface $channelPricing,
        protected \DateTimeInterface $loggedAt,
        protected int $price,
        protected ?int $originalPrice,
    ) {
    }

    public function getId()
    {
        return $this->id;
    }

    public function getChannelPricing(): ChannelPricingInterface
    {
        return $this->channelPricing;
    }

    public function getPrice(): int
    {
        return $this->price;
    }

    public function getOriginalPrice(): ?int
    {
        return $this->originalPrice;
    }

    public function getLoggedAt(): \DateTimeInterface
    {
        return $this->loggedAt;
    }
}

if (!class_exists(\Sylius\Component\Core\Model\ChannelPricingLogEntry::class, false)) {
    class_alias(ChannelPricingLogEntry::class, \Sylius\Component\Core\Model\ChannelPricingLogEntry::class);
}
