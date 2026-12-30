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

interface CalculatorInterface
{
    /** @param array<string, mixed> $configuration */
    public function calculate(ShipmentInterface $subject, array $configuration): int;

    public function getType(): string;
}

if (!interface_exists(\Sylius\Component\Shipping\Calculator\CalculatorInterface::class, false)) {
    class_alias(CalculatorInterface::class, \Sylius\Component\Shipping\Calculator\CalculatorInterface::class);
}
