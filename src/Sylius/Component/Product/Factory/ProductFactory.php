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

class_exists(\Sylius\Product\Factory\ProductFactory::class);

if (false) {
    /**
     * @deprecated since Sylius 2.4, use "\Sylius\Product\Factory\ProductFactory" instead.
     *
     * @template T of \Sylius\Product\Model\ProductInterface
     *
     * @extends \Sylius\Product\Factory\ProductFactory<T>
     */
    class ProductFactory extends \Sylius\Product\Factory\ProductFactory
    {
    }
}
