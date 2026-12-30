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

namespace Sylius\Core\Symfony\PriceHistory\CommandDispatcher;

use Doctrine\Common\Collections\ArrayCollection;
use Sylius\Core\Model\ChannelInterface;
use Sylius\Core\Model\ChannelPricingInterface;
use Sylius\Core\PriceHistory\Command\ApplyLowestPriceOnChannelPricings;
use Sylius\Core\PriceHistory\CommandDispatcher\ApplyLowestPriceOnChannelPricingsCommandDispatcherInterface;
use Sylius\Resource\Doctrine\Persistence\RepositoryInterface;
use Symfony\Component\Messenger\MessageBusInterface;

final class BatchedApplyLowestPriceOnChannelPricingsCommandDispatcher implements ApplyLowestPriceOnChannelPricingsCommandDispatcherInterface
{
    /** @param RepositoryInterface<ChannelPricingInterface> $channelPricingRepository */
    public function __construct(
        private RepositoryInterface $channelPricingRepository,
        private MessageBusInterface $commandBus,
        private int $batchSize,
    ) {
    }

    public function applyWithinChannel(ChannelInterface $channel): void
    {
        $limit = $this->batchSize;
        $offset = 0;

        while ([] !== ($channelPricingsIds = $this->getIdsBatch($channel, $limit, $offset))) {
            $this->commandBus->dispatch(new ApplyLowestPriceOnChannelPricings($channelPricingsIds));

            $offset += $limit;
        }
    }

    /** @return array<int> */
    private function getIdsBatch(ChannelInterface $channel, int $limit, int $offset): array
    {
        /** @var ChannelPricingInterface[] $channelPricings */
        $channelPricings = $this->channelPricingRepository->findBy(
            ['channelCode' => $channel->getCode()],
            ['id' => 'ASC'],
            $limit,
            $offset,
        );

        return (new ArrayCollection($channelPricings))
            ->map(fn (ChannelPricingInterface $channelPricing): mixed => $channelPricing->getId())
            ->getValues()
        ;
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\PriceHistory\CommandDispatcher\BatchedApplyLowestPriceOnChannelPricingsCommandDispatcher::class, false)) {
    class_alias(BatchedApplyLowestPriceOnChannelPricingsCommandDispatcher::class, \Sylius\Bundle\CoreBundle\PriceHistory\CommandDispatcher\BatchedApplyLowestPriceOnChannelPricingsCommandDispatcher::class);
}
