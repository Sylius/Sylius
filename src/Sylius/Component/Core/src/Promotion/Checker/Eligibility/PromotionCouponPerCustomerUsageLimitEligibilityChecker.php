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

namespace Sylius\Core\Promotion\Checker\Eligibility;

use Sylius\Component\Promotion\Checker\Eligibility\PromotionCouponEligibilityCheckerInterface;
use Sylius\Component\Promotion\Model\PromotionCouponInterface;
use Sylius\Component\Promotion\Model\PromotionSubjectInterface;
use Sylius\Core\Model\CustomerInterface;
use Sylius\Core\Model\OrderInterface;
use Sylius\Core\Model\PromotionCouponInterface as CorePromotionCouponInterface;
use Sylius\Core\Repository\OrderRepositoryInterface;

final class PromotionCouponPerCustomerUsageLimitEligibilityChecker implements PromotionCouponEligibilityCheckerInterface
{
    public function __construct(private OrderRepositoryInterface $orderRepository)
    {
    }

    public function isEligible(PromotionSubjectInterface $promotionSubject, PromotionCouponInterface $promotionCoupon): bool
    {
        if (!$promotionSubject instanceof OrderInterface) {
            return true;
        }

        if (!$promotionCoupon instanceof CorePromotionCouponInterface) {
            return true;
        }

        $perCustomerUsageLimit = $promotionCoupon->getPerCustomerUsageLimit();
        if ($perCustomerUsageLimit === null || false === $promotionCoupon->isTrackUsage()) {
            return true;
        }

        $customer = $promotionSubject->getCustomer();
        if (!$customer instanceof CustomerInterface || $customer->getId() === null) {
            return true;
        }

        $placedOrdersNumber = $this->orderRepository->countByCustomerAndCouponSince($customer, $promotionCoupon, $promotionCoupon->getTrackUsageSince());

        return $placedOrdersNumber < $perCustomerUsageLimit;
    }
}

if (!class_exists(\Sylius\Component\Core\Promotion\Checker\Eligibility\PromotionCouponPerCustomerUsageLimitEligibilityChecker::class, false)) {
    class_alias(PromotionCouponPerCustomerUsageLimitEligibilityChecker::class, \Sylius\Component\Core\Promotion\Checker\Eligibility\PromotionCouponPerCustomerUsageLimitEligibilityChecker::class);
}
