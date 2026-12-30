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

namespace Sylius\Locale\Checker;

interface LocaleUsageCheckerInterface
{
    public function isUsed(string $localeCode): bool;
}

if (!interface_exists(\Sylius\Bundle\LocaleBundle\Checker\LocaleUsageCheckerInterface::class, false)) {
    class_alias(LocaleUsageCheckerInterface::class, \Sylius\Bundle\LocaleBundle\Checker\LocaleUsageCheckerInterface::class);
}
