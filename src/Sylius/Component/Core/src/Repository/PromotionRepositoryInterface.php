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

use Sylius\Component\Channel\Model\ChannelInterface;
use Sylius\Component\Promotion\Repository\PromotionRepositoryInterface as BasePromotionRepositoryInterface;
use Sylius\Core\Model\PromotionInterface;

/**
 * @template T of PromotionInterface
 *
 * @extends BasePromotionRepositoryInterface<T>
 */
interface PromotionRepositoryInterface extends BasePromotionRepositoryInterface
{
    /**
     * @return array|PromotionInterface[]
     */
    public function findActiveByChannel(ChannelInterface $channel): array;

    /**
     * @return array|PromotionInterface[]
     */
    public function findActiveNonCouponBasedByChannel(ChannelInterface $channel): array;
}

if (!interface_exists(\Sylius\Component\Core\Repository\PromotionRepositoryInterface::class, false)) {
    class_alias(PromotionRepositoryInterface::class, \Sylius\Component\Core\Repository\PromotionRepositoryInterface::class);
}
