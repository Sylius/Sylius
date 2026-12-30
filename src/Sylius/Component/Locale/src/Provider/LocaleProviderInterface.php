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

namespace Sylius\Locale\Provider;

interface LocaleProviderInterface
{
    /**
     * @return string[]
     */
    public function getAvailableLocalesCodes(): array;

    public function getDefaultLocaleCode(): string;
}

if (!interface_exists(\Sylius\Component\Locale\Provider\LocaleProviderInterface::class, false)) {
    class_alias(LocaleProviderInterface::class, \Sylius\Component\Locale\Provider\LocaleProviderInterface::class);
}
