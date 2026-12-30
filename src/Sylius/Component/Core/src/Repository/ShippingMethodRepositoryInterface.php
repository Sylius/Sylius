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
use Sylius\Component\Shipping\Repository\ShippingMethodRepositoryInterface as BaseShippingMethodRepositoryInterface;
use Sylius\Core\Model\ChannelInterface;
use Sylius\Core\Model\ShippingMethodInterface;

/**
 * @template T of ShippingMethodInterface
 *
 * @extends BaseShippingMethodRepositoryInterface<T>
 */
interface ShippingMethodRepositoryInterface extends BaseShippingMethodRepositoryInterface
{
    public function createListQueryBuilder(string $locale): QueryBuilder;

    /**
     * @return T[]
     */
    public function findEnabledForChannel(ChannelInterface $channel): array;

    /**
     * @param array<array-key, mixed> $zones
     *
     * @return T[]
     */
    public function findEnabledForZonesAndChannel(array $zones, ChannelInterface $channel): array;

    /**
     * @return T[]
     */
    public function findByChannelCodeInConfiguration(string $channelCode): array;
}

if (!interface_exists(\Sylius\Component\Core\Repository\ShippingMethodRepositoryInterface::class, false)) {
    class_alias(ShippingMethodRepositoryInterface::class, \Sylius\Component\Core\Repository\ShippingMethodRepositoryInterface::class);
}
