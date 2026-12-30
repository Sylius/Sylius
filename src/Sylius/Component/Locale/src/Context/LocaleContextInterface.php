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

namespace Sylius\Locale\Context;

interface LocaleContextInterface
{
    /**
     * @throws LocaleNotFoundException
     */
    public function getLocaleCode(): string;
}

if (!interface_exists(\Sylius\Component\Locale\Context\LocaleContextInterface::class, false)) {
    class_alias(LocaleContextInterface::class, \Sylius\Component\Locale\Context\LocaleContextInterface::class);
}
