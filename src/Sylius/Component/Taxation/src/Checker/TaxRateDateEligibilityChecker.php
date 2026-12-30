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

namespace Sylius\Taxation\Checker;

use Sylius\Taxation\Model\TaxRateInterface;
use Symfony\Component\Clock\ClockInterface;

final class TaxRateDateEligibilityChecker implements TaxRateDateEligibilityCheckerInterface
{
    public function __construct(
        private ClockInterface $clock,
    ) {
    }

    public function isEligible(TaxRateInterface $taxRate): bool
    {
        $date = $this->clock->now();
        $startDate = $taxRate->getStartDate();
        $endDate = $taxRate->getEndDate();

        return (null === $startDate || $startDate <= $date) && (null === $endDate || $endDate >= $date);
    }
}

if (!class_exists(\Sylius\Component\Taxation\Checker\TaxRateDateEligibilityChecker::class, false)) {
    class_alias(TaxRateDateEligibilityChecker::class, \Sylius\Component\Taxation\Checker\TaxRateDateEligibilityChecker::class);
}
