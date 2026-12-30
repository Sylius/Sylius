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

namespace Sylius\Product\Checker;

use Sylius\Product\Model\ProductInterface;
use Sylius\Product\Model\ProductVariantInterface;

interface ProductVariantsParityCheckerInterface
{
    public function checkParity(ProductVariantInterface $variant, ProductInterface $product): bool;
}

if (!interface_exists(\Sylius\Component\Product\Checker\ProductVariantsParityCheckerInterface::class, false)) {
    class_alias(ProductVariantsParityCheckerInterface::class, \Sylius\Component\Product\Checker\ProductVariantsParityCheckerInterface::class);
}
