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

use Sylius\Promotion\Model\PromotionInterface;
use Sylius\Promotion\Model\PromotionSubjectInterface;

final class PromotionArchivalEligibilityChecker implements PromotionEligibilityCheckerInterface
{
    public function isEligible(PromotionSubjectInterface $promotionSubject, PromotionInterface $promotion): bool
    {
        return null === $promotion->getArchivedAt();
    }
}

if (!class_exists(\Sylius\Component\Promotion\Checker\Eligibility\PromotionArchivalEligibilityChecker::class, false)) {
    class_alias(PromotionArchivalEligibilityChecker::class, \Sylius\Component\Promotion\Checker\Eligibility\PromotionArchivalEligibilityChecker::class);
}
