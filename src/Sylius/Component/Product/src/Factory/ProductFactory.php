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
 * @template T of ProductInterface
 *
 * @implements ProductFactoryInterface<T>
 */
class ProductFactory implements ProductFactoryInterface
{
    /**
     * @param FactoryInterface<T> $factory
     * @param FactoryInterface<ProductVariantInterface> $variantFactory
     */
    public function __construct(
        private FactoryInterface $factory,
        private FactoryInterface $variantFactory,
    ) {
    }

    public function createNew(): ProductInterface
    {
        return $this->factory->createNew();
    }

    public function createWithVariant(): ProductInterface
    {
        $variant = $this->variantFactory->createNew();

        /** @var ProductInterface $product */
        $product = $this->factory->createNew();
        $product->addVariant($variant);

        return $product;
    }
}

if (!class_exists(\Sylius\Component\Product\Factory\ProductFactory::class, false)) {
    class_alias(ProductFactory::class, \Sylius\Component\Product\Factory\ProductFactory::class);
}
