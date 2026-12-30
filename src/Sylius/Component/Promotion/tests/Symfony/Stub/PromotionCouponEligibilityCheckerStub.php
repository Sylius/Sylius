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

namespace Tests\Sylius\Promotion\Symfony\Stub;

use Sylius\Promotion\Attribute\AsPromotionCouponEligibilityChecker;
use Sylius\Promotion\Checker\Eligibility\PromotionCouponEligibilityCheckerInterface;
use Sylius\Promotion\Model\PromotionCouponInterface;
use Sylius\Promotion\Model\PromotionSubjectInterface;

#[AsPromotionCouponEligibilityChecker(priority: 20)]
final class PromotionCouponEligibilityCheckerStub implements PromotionCouponEligibilityCheckerInterface
{
    public function isEligible(PromotionSubjectInterface $promotionSubject, PromotionCouponInterface $promotionCoupon): bool
    {
        return true;
    }
}
