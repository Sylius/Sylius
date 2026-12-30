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

namespace Sylius\Core\Checker\Eligibility;

use Sylius\Component\Channel\Model\ChannelAwareInterface;
use Sylius\Component\Promotion\Checker\Eligibility\PromotionCouponEligibilityCheckerInterface;
use Sylius\Component\Promotion\Model\PromotionCouponInterface;
use Sylius\Component\Promotion\Model\PromotionSubjectInterface;
use Sylius\Core\Model\PromotionInterface;
use Webmozart\Assert\Assert;

final class PromotionCouponChannelEligibilityChecker implements PromotionCouponEligibilityCheckerInterface
{
    public function isEligible(PromotionSubjectInterface $promotionSubject, PromotionCouponInterface $promotionCoupon): bool
    {
        Assert::isInstanceOf($promotionSubject, ChannelAwareInterface::class);
        $orderChannel = $promotionSubject->getChannel();
        Assert::notNull($orderChannel);

        $promotion = $promotionCoupon->getPromotion();
        Assert::isInstanceOf($promotion, PromotionInterface::class);

        return $promotion->hasChannel($orderChannel);
    }
}

if (!class_exists(\Sylius\Component\Core\Checker\Eligibility\PromotionCouponChannelEligibilityChecker::class, false)) {
    class_alias(PromotionCouponChannelEligibilityChecker::class, \Sylius\Component\Core\Checker\Eligibility\PromotionCouponChannelEligibilityChecker::class);
}
