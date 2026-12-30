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

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Sylius\Component\Channel\Model\ChannelInterface as BaseChannelInterface;
use Sylius\Component\Promotion\Model\Promotion as BasePromotion;
use Webmozart\Assert\Assert;

class Promotion extends BasePromotion implements PromotionInterface
{
    /** @var int */
    protected $version = 1;

    /** @var Collection<array-key, ChannelInterface> */
    protected $channels;

    public function __construct()
    {
        parent::__construct();
        $this->channels = new ArrayCollection();
    }

    public function getChannels(): Collection
    {
        /** @phpstan-ignore-next-line */
        return $this->channels;
    }

    public function addChannel(BaseChannelInterface $channel): void
    {
        Assert::isInstanceOf($channel, ChannelInterface::class);
        if (!$this->hasChannel($channel)) {
            $this->channels->add($channel);
        }
    }

    public function removeChannel(BaseChannelInterface $channel): void
    {
        Assert::isInstanceOf($channel, ChannelInterface::class);
        if ($this->hasChannel($channel)) {
            $this->channels->removeElement($channel);
        }
    }

    public function hasChannel(BaseChannelInterface $channel): bool
    {
        return $this->channels->contains($channel);
    }

    public function getVersion(): ?int
    {
        trigger_deprecation(
            'sylius/core',
            '2.3',
            'The "%s()" method is deprecated since Sylius 2.3 and will be removed in Sylius 3.0.',
            __METHOD__,
        );

        return $this->version;
    }

    public function setVersion(?int $version): void
    {
        trigger_deprecation(
            'sylius/core',
            '2.3',
            'The "%s()" method is deprecated since Sylius 2.3 and will be removed in Sylius 3.0.',
            __METHOD__,
        );

        $this->version = $version;
    }
}

if (!class_exists(\Sylius\Component\Core\Model\Promotion::class, false)) {
    class_alias(Promotion::class, \Sylius\Component\Core\Model\Promotion::class);
}
