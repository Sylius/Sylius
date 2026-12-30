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

namespace Sylius\Promotion\Attribute;

#[\Attribute(\Attribute::TARGET_CLASS)]
final class AsPromotionCouponEligibilityChecker
{
    public const SERVICE_TAG = 'sylius.promotion_coupon_eligibility_checker';

    public function __construct(private int $priority = 0)
    {
    }

    public function getPriority(): int
    {
        return $this->priority;
    }
}

if (!class_exists(\Sylius\Bundle\PromotionBundle\Attribute\AsPromotionCouponEligibilityChecker::class, false)) {
    class_alias(AsPromotionCouponEligibilityChecker::class, \Sylius\Bundle\PromotionBundle\Attribute\AsPromotionCouponEligibilityChecker::class);
}
