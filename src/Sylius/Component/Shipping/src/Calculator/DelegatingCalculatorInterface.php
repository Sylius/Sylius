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

interface DelegatingCalculatorInterface
{
    public function calculate(ShipmentInterface $subject): int;
}

if (!interface_exists(\Sylius\Component\Shipping\Calculator\DelegatingCalculatorInterface::class, false)) {
    class_alias(DelegatingCalculatorInterface::class, \Sylius\Component\Shipping\Calculator\DelegatingCalculatorInterface::class);
}
