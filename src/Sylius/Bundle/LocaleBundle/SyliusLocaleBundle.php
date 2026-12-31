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

namespace Sylius\Bundle\LocaleBundle;

class_exists(\Sylius\Locale\Symfony\SyliusLocaleBundle::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Locale\Symfony\SyliusLocaleBundle" instead. */
    final class SyliusLocaleBundle extends \Sylius\Locale\Symfony\SyliusLocaleBundle
    {
    }
}
