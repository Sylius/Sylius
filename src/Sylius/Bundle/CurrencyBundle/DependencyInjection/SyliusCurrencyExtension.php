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

namespace Sylius\Bundle\CurrencyBundle\DependencyInjection;

class_exists(\Sylius\Currency\Symfony\DependencyInjection\SyliusCurrencyExtension::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Currency\Symfony\DependencyInjection\SyliusCurrencyExtension" instead. */
    final class SyliusCurrencyExtension extends \Sylius\Currency\Symfony\DependencyInjection\SyliusCurrencyExtension
    {
    }
}
