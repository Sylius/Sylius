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

final class DefaultCalculator implements CalculatorInterface
{
    public function calculate(float $base, TaxRateInterface $rate): float
    {
        if ($rate->isIncludedInPrice()) {
            return round($base - ($base / (1 + $rate->getAmount())));
        }

        return round($base * $rate->getAmount());
    }
}

if (!class_exists(\Sylius\Component\Taxation\Calculator\DefaultCalculator::class, false)) {
    class_alias(DefaultCalculator::class, \Sylius\Component\Taxation\Calculator\DefaultCalculator::class);
}
