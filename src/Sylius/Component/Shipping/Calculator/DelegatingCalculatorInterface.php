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

namespace Sylius\Component\Shipping\Calculator;

interface_exists(\Sylius\Shipping\Calculator\DelegatingCalculatorInterface::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Shipping\Calculator\DelegatingCalculatorInterface" instead. */
    interface DelegatingCalculatorInterface extends \Sylius\Shipping\Calculator\DelegatingCalculatorInterface
    {
    }
}
