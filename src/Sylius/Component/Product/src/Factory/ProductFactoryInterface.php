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
use Sylius\Resource\Factory\TranslatableFactoryInterface;

/**
 * @template T of ProductInterface
 *
 * @extends TranslatableFactoryInterface<T>
 */
interface ProductFactoryInterface extends TranslatableFactoryInterface
{
    /** @return T */
    public function createWithVariant(): ProductInterface;
}

if (!interface_exists(\Sylius\Component\Product\Factory\ProductFactoryInterface::class, false)) {
    class_alias(ProductFactoryInterface::class, \Sylius\Component\Product\Factory\ProductFactoryInterface::class);
}
