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

namespace Sylius\Promotion\Factory;

use Sylius\Promotion\Model\PromotionCouponInterface;
use Sylius\Promotion\Model\PromotionInterface;
use Sylius\Resource\Factory\FactoryInterface;

/**
 * @template T of PromotionCouponInterface
 *
 * @extends FactoryInterface<T>
 */
interface PromotionCouponFactoryInterface extends FactoryInterface
{
    /**
     * @throws \InvalidArgumentException
     */
    public function createForPromotion(PromotionInterface $promotion): PromotionCouponInterface;
}

if (!interface_exists(\Sylius\Component\Promotion\Factory\PromotionCouponFactoryInterface::class, false)) {
    class_alias(PromotionCouponFactoryInterface::class, \Sylius\Component\Promotion\Factory\PromotionCouponFactoryInterface::class);
}
