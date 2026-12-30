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

use Sylius\Component\Channel\Repository\ChannelRepositoryInterface;
use Sylius\Core\Model\ChannelInterface;
use Sylius\Core\Model\ChannelPriceHistoryConfigInterface;
use Sylius\Core\PriceHistory\CommandDispatcher\ApplyLowestPriceOnChannelPricingsCommandDispatcherInterface;
use Webmozart\Assert\Assert;

final class ProcessLowestPricesOnChannelPriceHistoryConfigChangeObserver implements EntityObserverInterface
{
    /** @var array<string, mixed> */
    private array $configsCurrentlyProcessed = [];

    public function __construct(
        private ChannelRepositoryInterface $channelRepository,
        private ApplyLowestPriceOnChannelPricingsCommandDispatcherInterface $commandDispatcher,
    ) {
    }

    public function onChange(object $entity): void
    {
        Assert::isInstanceOf($entity, ChannelPriceHistoryConfigInterface::class);
        /** @var ChannelInterface|null $channel */
        $channel = $this->channelRepository->findOneBy(['channelPriceHistoryConfig' => $entity]);
        if (null === $channel) {
            return;
        }

        $this->configsCurrentlyProcessed = [$entity->getId() => true];

        $this->commandDispatcher->applyWithinChannel($channel);

        unset($this->configsCurrentlyProcessed[$entity->getId()]);
    }

    public function supports(object $entity): bool
    {
        return
            $entity instanceof ChannelPriceHistoryConfigInterface &&
            null !== $entity->getId() &&
            !isset($this->configsCurrentlyProcessed[$entity->getId()])
        ;
    }

    public function observedFields(): array
    {
        return ['lowestPriceForDiscountedProductsCheckingPeriod'];
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\PriceHistory\EntityObserver\ProcessLowestPricesOnChannelPriceHistoryConfigChangeObserver::class, false)) {
    class_alias(ProcessLowestPricesOnChannelPriceHistoryConfigChangeObserver::class, \Sylius\Bundle\CoreBundle\PriceHistory\EntityObserver\ProcessLowestPricesOnChannelPriceHistoryConfigChangeObserver::class);
}
