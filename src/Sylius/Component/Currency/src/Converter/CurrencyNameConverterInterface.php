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

namespace Sylius\Currency\Converter;

interface CurrencyNameConverterInterface
{
    /**
     * @throws \InvalidArgumentException
     */
    public function convertToCode(string $name, ?string $locale = null): string;
}

if (!interface_exists(\Sylius\Component\Currency\Converter\CurrencyNameConverterInterface::class, false)) {
    class_alias(CurrencyNameConverterInterface::class, \Sylius\Component\Currency\Converter\CurrencyNameConverterInterface::class);
}
