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

namespace Sylius\Bundle\InventoryBundle;

class_exists(\Sylius\Inventory\Symfony\SyliusInventoryBundle::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Inventory\Symfony\SyliusInventoryBundle" instead. */
    final class SyliusInventoryBundle extends \Sylius\Inventory\Symfony\SyliusInventoryBundle
    {
    }
}
