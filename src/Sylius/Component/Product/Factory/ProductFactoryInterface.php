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

namespace Sylius\Component\Product\Factory;

interface_exists(\Sylius\Product\Factory\ProductFactoryInterface::class);

if (false) {
    /**
     * @deprecated since Sylius 2.4, use "\Sylius\Product\Factory\ProductFactoryInterface" instead.
     *
     * @template T of \Sylius\Product\Model\ProductInterface
     *
     * @extends \Sylius\Product\Factory\ProductFactoryInterface<T>
     */
    interface ProductFactoryInterface extends \Sylius\Product\Factory\ProductFactoryInterface
    {
    }
}
