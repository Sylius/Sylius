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

namespace Sylius\Product\Generator;

use Sylius\Product\Exception\ProductWithoutOptionsException;
use Sylius\Product\Exception\ProductWithoutOptionsValuesException;
use Sylius\Product\Model\ProductInterface;

interface ProductVariantGeneratorInterface
{
    /**
     * @throws ProductWithoutOptionsException
     * @throws ProductWithoutOptionsValuesException
     */
    public function generate(ProductInterface $product): void;
}

if (!interface_exists(\Sylius\Component\Product\Generator\ProductVariantGeneratorInterface::class, false)) {
    class_alias(ProductVariantGeneratorInterface::class, \Sylius\Component\Product\Generator\ProductVariantGeneratorInterface::class);
}
