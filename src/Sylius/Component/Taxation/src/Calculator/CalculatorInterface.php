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

interface CalculatorInterface
{
    public function calculate(float $base, TaxRateInterface $rate): float;
}

if (!interface_exists(\Sylius\Component\Taxation\Calculator\CalculatorInterface::class, false)) {
    class_alias(CalculatorInterface::class, \Sylius\Component\Taxation\Calculator\CalculatorInterface::class);
}
