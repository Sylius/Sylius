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

class UndefinedShippingMethodException extends \InvalidArgumentException
{
}

if (!class_exists(\Sylius\Component\Shipping\Calculator\UndefinedShippingMethodException::class, false)) {
    class_alias(UndefinedShippingMethodException::class, \Sylius\Component\Shipping\Calculator\UndefinedShippingMethodException::class);
}
