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

namespace Sylius\Addressing\Converter;

use Symfony\Component\Intl\Countries;

final class CountryNameConverter implements CountryNameConverterInterface
{
    public function convertToCode(string $name, string $locale = 'en'): string
    {
        $names = Countries::getNames($locale);
        $countryCode = array_search($name, $names, true);

        if (false === $countryCode) {
            throw new \InvalidArgumentException(sprintf(
                'Country "%s" not found! Available names: %s.',
                $name,
                implode(', ', $names),
            ));
        }

        return $countryCode;
    }
}

if (!class_exists(\Sylius\Component\Addressing\Converter\CountryNameConverter::class, false)) {
    class_alias(CountryNameConverter::class, \Sylius\Component\Addressing\Converter\CountryNameConverter::class);
}
