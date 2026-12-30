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

final class ProductVariantsParityChecker implements ProductVariantsParityCheckerInterface
{
    public function checkParity(ProductVariantInterface $variant, ProductInterface $product): bool
    {
        foreach ($product->getVariants() as $existingVariant) {
            // This check is require, because this function has to look for any other different variant with same option values set
            if ($variant === $existingVariant || count($variant->getOptionValues()) !== count($product->getOptions())) {
                continue;
            }

            if ($this->matchOptions($variant, $existingVariant)) {
                return true;
            }
        }

        return false;
    }

    private function matchOptions(ProductVariantInterface $variant, ProductVariantInterface $existingVariant): bool
    {
        foreach ($variant->getOptionValues() as $option) {
            if (!$existingVariant->hasOptionValue($option)) {
                return false;
            }
        }

        return true;
    }
}

if (!class_exists(\Sylius\Component\Product\Checker\ProductVariantsParityChecker::class, false)) {
    class_alias(ProductVariantsParityChecker::class, \Sylius\Component\Product\Checker\ProductVariantsParityChecker::class);
}
