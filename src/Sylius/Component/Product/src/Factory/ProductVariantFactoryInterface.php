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

namespace Sylius\Product\Factory;

use Sylius\Product\Model\ProductInterface;
use Sylius\Product\Model\ProductVariantInterface;
use Sylius\Resource\Factory\FactoryInterface;

/**
 * @template T of ProductVariantInterface
 *
 * @extends FactoryInterface<T>
 */
interface ProductVariantFactoryInterface extends FactoryInterface
{
    /** @return T */
    public function createForProduct(ProductInterface $product): ProductVariantInterface;
}

if (!interface_exists(\Sylius\Component\Product\Factory\ProductVariantFactoryInterface::class, false)) {
    class_alias(ProductVariantFactoryInterface::class, \Sylius\Component\Product\Factory\ProductVariantFactoryInterface::class);
}
