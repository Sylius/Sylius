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

namespace Tests\Sylius\Taxation\Symfony\Stub;

use Sylius\Taxation\Attribute\AsTaxCalculator;
use Sylius\Taxation\Calculator\CalculatorInterface;
use Sylius\Taxation\Model\TaxRateInterface;

#[AsTaxCalculator(calculator: 'test')]
final class TaxCalculatorStub implements CalculatorInterface
{
    public function calculate(float $base, TaxRateInterface $rate): float
    {
        return 0.0;
    }
}
