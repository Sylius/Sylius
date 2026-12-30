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

namespace Sylius\Core\Repository;

use Doctrine\ORM\QueryBuilder;
use Sylius\Core\Model\ChannelPricingInterface;
use Sylius\Core\Model\ChannelPricingLogEntryInterface;
use Sylius\Resource\Doctrine\Persistence\RepositoryInterface;

/**
 * @template T of ChannelPricingLogEntryInterface
 *
 * @extends RepositoryInterface<T>
 */
interface ChannelPricingLogEntryRepositoryInterface extends RepositoryInterface
{
    public function createByChannelPricingIdListQueryBuilder(mixed $channelPricingId): QueryBuilder;

    public function findLatestOneByChannelPricing(ChannelPricingInterface $channelPricing): ?ChannelPricingLogEntryInterface;

    public function findLowestPriceInPeriod(
        int $latestChannelPricingLogEntryId,
        ChannelPricingInterface $channelPricing,
        \DateTimeInterface $startDate,
    ): ?int;

    /**
     * @return array|ChannelPricingLogEntryInterface[]
     */
    public function findOlderThan(\DateTimeInterface $date, ?int $limit = null): array;
}

if (!interface_exists(\Sylius\Component\Core\Repository\ChannelPricingLogEntryRepositoryInterface::class, false)) {
    class_alias(ChannelPricingLogEntryRepositoryInterface::class, \Sylius\Component\Core\Repository\ChannelPricingLogEntryRepositoryInterface::class);
}
