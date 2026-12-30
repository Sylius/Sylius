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

namespace Sylius\Component\Currency\Converter;

class_exists(\Sylius\Currency\Converter\CurrencyConverter::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Currency\Converter\CurrencyConverter" instead. */
    final class CurrencyConverter extends \Sylius\Currency\Converter\CurrencyConverter
    {
    }
}
