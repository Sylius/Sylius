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

namespace Sylius\Shipping\Calculator;

use Sylius\Shipping\Model\ShipmentInterface;

final class PerUnitRateCalculator implements CalculatorInterface
{
    /** @param array<string, mixed> $configuration */
    public function calculate(ShipmentInterface $subject, array $configuration): int
    {
        return (int) ($configuration['amount'] * $subject->getShippingUnitCount());
    }

    public function getType(): string
    {
        return 'per_unit_rate';
    }
}

if (!class_exists(\Sylius\Component\Shipping\Calculator\PerUnitRateCalculator::class, false)) {
    class_alias(PerUnitRateCalculator::class, \Sylius\Component\Shipping\Calculator\PerUnitRateCalculator::class);
}
