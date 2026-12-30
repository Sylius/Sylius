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

namespace Sylius\Component\Promotion\Factory;

class_exists(\Sylius\Promotion\Factory\PromotionCouponFactory::class);

if (false) {
    /**
     * @deprecated since Sylius 2.4, use "\Sylius\Promotion\Factory\PromotionCouponFactory" instead.
     *
     * @template T of \Sylius\Promotion\Model\PromotionCouponInterface
     *
     * @extends \Sylius\Promotion\Factory\PromotionCouponFactory<T>
     */
    final class PromotionCouponFactory extends \Sylius\Promotion\Factory\PromotionCouponFactory
    {
    }
}
