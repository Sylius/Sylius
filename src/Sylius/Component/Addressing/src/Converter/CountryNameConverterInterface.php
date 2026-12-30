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

interface CountryNameConverterInterface
{
    /**
     * @throws \InvalidArgumentException
     */
    public function convertToCode(string $name, string $locale = 'en'): string;
}

if (!interface_exists(\Sylius\Component\Addressing\Converter\CountryNameConverterInterface::class, false)) {
    class_alias(CountryNameConverterInterface::class, \Sylius\Component\Addressing\Converter\CountryNameConverterInterface::class);
}
