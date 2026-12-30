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

interface DefaultCalculators
{
    /**
     * Flat rate per shipment calculator.
     */
    public const FLAT_RATE = 'flat_rate';

    /**
     * Fixed price per unit calculator.
     */
    public const PER_UNIT_RATE = 'per_unit_rate';
}

if (!interface_exists(\Sylius\Component\Shipping\Calculator\DefaultCalculators::class, false)) {
    class_alias(DefaultCalculators::class, \Sylius\Component\Shipping\Calculator\DefaultCalculators::class);
}
