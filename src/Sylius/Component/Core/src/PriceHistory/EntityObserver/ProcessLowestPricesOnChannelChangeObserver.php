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

namespace Sylius\Core\PriceHistory\EntityObserver;

use Sylius\Core\Model\ChannelInterface;
use Sylius\Core\PriceHistory\CommandDispatcher\ApplyLowestPriceOnChannelPricingsCommandDispatcherInterface;
use Webmozart\Assert\Assert;

final class ProcessLowestPricesOnChannelChangeObserver implements EntityObserverInterface
{
    /** @var array<mixed> */
    private array $channelsCurrentlyProcessed = [];

    public function __construct(private ApplyLowestPriceOnChannelPricingsCommandDispatcherInterface $commandDispatcher)
    {
    }

    public function onChange(object $entity): void
    {
        Assert::isInstanceOf($entity, ChannelInterface::class);

        $this->channelsCurrentlyProcessed = [(string) $entity->getCode() => true];

        $this->commandDispatcher->applyWithinChannel($entity);

        unset($this->channelsCurrentlyProcessed[(string) $entity->getCode()]);
    }

    public function supports(object $entity): bool
    {
        return
            $entity instanceof ChannelInterface &&
            !isset($this->channelsCurrentlyProcessed[$entity->getCode()]) &&
            $this->hasNewPriceHistoryConfig($entity)
        ;
    }

    public function observedFields(): array
    {
        return ['channelPriceHistoryConfig'];
    }

    private function hasNewPriceHistoryConfig(ChannelInterface $channel): bool
    {
        return
            (null !== $config = $channel->getChannelPriceHistoryConfig()) &&
            null === $config->getId()
        ;
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\PriceHistory\EntityObserver\ProcessLowestPricesOnChannelChangeObserver::class, false)) {
    class_alias(ProcessLowestPricesOnChannelChangeObserver::class, \Sylius\Bundle\CoreBundle\PriceHistory\EntityObserver\ProcessLowestPricesOnChannelChangeObserver::class);
}
