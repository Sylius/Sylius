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

namespace Sylius\Bundle\ApiBundle\Checker;

use Sylius\Core\Model\OrderInterface;
use Sylius\Core\Model\PromotionCouponInterface;

interface AppliedCouponEligibilityCheckerInterface
{
    public function isEligible(?PromotionCouponInterface $promotionCoupon, OrderInterface $cart): bool;
}
