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

final class PromotionCouponDurationEligibilityChecker implements PromotionCouponEligibilityCheckerInterface
{
    public function isEligible(PromotionSubjectInterface $promotionSubject, PromotionCouponInterface $promotionCoupon): bool
    {
        $endsAt = $promotionCoupon->getExpiresAt();

        return $endsAt === null || new \DateTime() < $endsAt;
    }
}

if (!class_exists(\Sylius\Component\Promotion\Checker\Eligibility\PromotionCouponDurationEligibilityChecker::class, false)) {
    class_alias(PromotionCouponDurationEligibilityChecker::class, \Sylius\Component\Promotion\Checker\Eligibility\PromotionCouponDurationEligibilityChecker::class);
}
