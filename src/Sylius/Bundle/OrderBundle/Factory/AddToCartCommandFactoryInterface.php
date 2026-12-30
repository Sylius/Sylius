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

namespace Sylius\Bundle\OrderBundle\Factory;

interface_exists(\Sylius\Order\Factory\AddToCartCommandFactoryInterface::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Order\Factory\AddToCartCommandFactoryInterface" instead. */
    interface AddToCartCommandFactoryInterface extends \Sylius\Order\Factory\AddToCartCommandFactoryInterface
    {
    }
}
