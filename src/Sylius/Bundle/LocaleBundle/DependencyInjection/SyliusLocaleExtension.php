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

namespace Sylius\Bundle\LocaleBundle\DependencyInjection;

class_exists(\Sylius\Locale\Symfony\DependencyInjection\SyliusLocaleExtension::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Locale\Symfony\DependencyInjection\SyliusLocaleExtension" instead. */
    final class SyliusLocaleExtension extends \Sylius\Locale\Symfony\DependencyInjection\SyliusLocaleExtension
    {
    }
}
