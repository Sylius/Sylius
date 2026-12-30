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

use Sylius\Product\Model\ProductInterface;
use Sylius\Product\Model\ProductVariantInterface;

final class CompositeProductVariantResolver implements ProductVariantResolverInterface
{
    /**
     * @param ProductVariantResolverInterface[] $productVariantResolvers
     */
    public function __construct(private iterable $productVariantResolvers)
    {
    }

    public function getVariant(ProductInterface $subject): ?ProductVariantInterface
    {
        foreach ($this->productVariantResolvers as $resolver) {
            $variant = $resolver->getVariant($subject);
            if (null !== $variant) {
                return $variant;
            }
        }

        return null;
    }
}

if (!class_exists(\Sylius\Component\Product\Resolver\CompositeProductVariantResolver::class, false)) {
    class_alias(CompositeProductVariantResolver::class, \Sylius\Component\Product\Resolver\CompositeProductVariantResolver::class);
}
