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

namespace Sylius\Taxation\Calculator;

use Sylius\Taxation\Model\TaxRateInterface;

final class DecimalCalculator implements CalculatorInterface
{
    public function calculate(float $base, TaxRateInterface $rate): float
    {
        if ($rate->isIncludedInPrice()) {
            return $base - ($base / (1 + $rate->getAmount()));
        }

        return $base * $rate->getAmount();
    }
}

if (!class_exists(\Sylius\Component\Taxation\Calculator\DecimalCalculator::class, false)) {
    class_alias(DecimalCalculator::class, \Sylius\Component\Taxation\Calculator\DecimalCalculator::class);
}
