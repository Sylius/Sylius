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

namespace Sylius\Promotion\Checker\Eligibility;

use Sylius\Promotion\Model\PromotionCouponInterface;
use Sylius\Promotion\Model\PromotionSubjectInterface;

final class PromotionCouponUsageLimitEligibilityChecker implements PromotionCouponEligibilityCheckerInterface
{
    public function isEligible(PromotionSubjectInterface $promotionSubject, PromotionCouponInterface $promotionCoupon): bool
    {
        if ((null === $usageLimit = $promotionCoupon->getUsageLimit()) || false === $promotionCoupon->isTrackUsage()) {
            return true;
        }

        return $promotionCoupon->getUsed() < $usageLimit;
    }
}

if (!class_exists(\Sylius\Component\Promotion\Checker\Eligibility\PromotionCouponUsageLimitEligibilityChecker::class, false)) {
    class_alias(PromotionCouponUsageLimitEligibilityChecker::class, \Sylius\Component\Promotion\Checker\Eligibility\PromotionCouponUsageLimitEligibilityChecker::class);
}
