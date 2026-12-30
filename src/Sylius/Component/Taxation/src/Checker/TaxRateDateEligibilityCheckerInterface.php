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

interface TaxRateDateEligibilityCheckerInterface
{
    public function isEligible(TaxRateInterface $taxRate): bool;
}

if (!interface_exists(\Sylius\Component\Taxation\Checker\TaxRateDateEligibilityCheckerInterface::class, false)) {
    class_alias(TaxRateDateEligibilityCheckerInterface::class, \Sylius\Component\Taxation\Checker\TaxRateDateEligibilityCheckerInterface::class);
}
