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

namespace Tests\Sylius\Product\Symfony\Stub;

use Sylius\Product\Attribute\AsProductVariantResolver;
use Sylius\Product\Model\ProductInterface;
use Sylius\Product\Model\ProductVariantInterface;
use Sylius\Product\Resolver\ProductVariantResolverInterface;

#[AsProductVariantResolver(priority: 50)]
final class ProductVariantResolverStub implements ProductVariantResolverInterface
{
    public function getVariant(ProductInterface $subject): ?ProductVariantInterface
    {
        return null;
    }
}
