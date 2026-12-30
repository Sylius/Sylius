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

namespace Sylius\Bundle\LocaleBundle\Checker;

interface_exists(\Sylius\Locale\Checker\LocaleUsageCheckerInterface::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Locale\Checker\LocaleUsageCheckerInterface" instead. */
    interface LocaleUsageCheckerInterface extends \Sylius\Locale\Checker\LocaleUsageCheckerInterface
    {
    }
}
