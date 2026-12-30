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

namespace Sylius\Bundle\OrderBundle;

class_exists(\Sylius\Order\Symfony\SyliusOrderBundle::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Order\Symfony\SyliusOrderBundle" instead. */
    final class SyliusOrderBundle extends \Sylius\Order\Symfony\SyliusOrderBundle
    {
    }
}
