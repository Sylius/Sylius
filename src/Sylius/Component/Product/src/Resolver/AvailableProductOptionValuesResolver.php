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

namespace Sylius\Product\Resolver;

use Doctrine\Common\Collections\Collection;
use Sylius\Product\Model\ProductInterface;
use Sylius\Product\Model\ProductOptionInterface;
use Sylius\Product\Model\ProductOptionValueInterface;

final class AvailableProductOptionValuesResolver implements AvailableProductOptionValuesResolverInterface
{
    public function resolve(ProductInterface $product, ProductOptionInterface $productOption): Collection
    {
        if (!$product->hasOption($productOption)) {
            throw new \InvalidArgumentException(
                sprintf(
                    'Cannot resolve available product option values. Option "%s" does not belong to product "%s".',
                    $productOption->getCode(),
                    $product->getCode(),
                ),
            );
        }

        return $productOption->getValues()->filter(
            static function (ProductOptionValueInterface $productOptionValue) use ($product) {
                foreach ($product->getEnabledVariants() as $productVariant) {
                    if ($productVariant->hasOptionValue($productOptionValue)) {
                        return true;
                    }
                }

                return false;
            },
        );
    }
}

if (!class_exists(\Sylius\Component\Product\Resolver\AvailableProductOptionValuesResolver::class, false)) {
    class_alias(AvailableProductOptionValuesResolver::class, \Sylius\Component\Product\Resolver\AvailableProductOptionValuesResolver::class);
}
