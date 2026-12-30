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

namespace Sylius\Component\Promotion\Repository;

interface_exists(\Sylius\Promotion\Repository\PromotionCouponRepositoryInterface::class);

if (false) {
    /**
     * @deprecated since Sylius 2.4, use "\Sylius\Promotion\Repository\PromotionCouponRepositoryInterface" instead.
     *
     * @template T of \Sylius\Promotion\Model\PromotionCouponInterface
     *
     * @extends \Sylius\Promotion\Repository\PromotionCouponRepositoryInterface<T>
     */
    interface PromotionCouponRepositoryInterface extends \Sylius\Promotion\Repository\PromotionCouponRepositoryInterface
    {
    }
}
