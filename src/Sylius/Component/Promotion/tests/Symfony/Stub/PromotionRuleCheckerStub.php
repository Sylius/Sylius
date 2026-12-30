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

use Sylius\Promotion\Attribute\AsPromotionRuleChecker;
use Sylius\Promotion\Checker\Rule\RuleCheckerInterface;
use Sylius\Promotion\Model\PromotionSubjectInterface;

#[AsPromotionRuleChecker(type: 'test', label: 'Test', formType: 'SomeFormType', priority: 40)]
final class PromotionRuleCheckerStub implements RuleCheckerInterface
{
    public function isEligible(PromotionSubjectInterface $subject, array $configuration): bool
    {
        return true;
    }
}
