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

use Sylius\Promotion\Attribute\AsPromotionEligibilityChecker;
use Sylius\Promotion\Checker\Eligibility\PromotionEligibilityCheckerInterface;
use Sylius\Promotion\Model\PromotionInterface;
use Sylius\Promotion\Model\PromotionSubjectInterface;

#[AsPromotionEligibilityChecker(priority: 30)]
final class PromotionEligibilityCheckerStub implements PromotionEligibilityCheckerInterface
{
    public function isEligible(PromotionSubjectInterface $promotionSubject, PromotionInterface $promotion): bool
    {
        return true;
    }
}
