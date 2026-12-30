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

namespace Sylius\Promotion\Checker\Rule;

use Sylius\Promotion\Model\PromotionSubjectInterface;

interface RuleCheckerInterface
{
    /** @param array<string, mixed> $configuration */
    public function isEligible(PromotionSubjectInterface $subject, array $configuration): bool;
}

if (!interface_exists(\Sylius\Component\Promotion\Checker\Rule\RuleCheckerInterface::class, false)) {
    class_alias(RuleCheckerInterface::class, \Sylius\Component\Promotion\Checker\Rule\RuleCheckerInterface::class);
}
