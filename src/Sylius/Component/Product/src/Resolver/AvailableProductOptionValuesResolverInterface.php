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

interface AvailableProductOptionValuesResolverInterface
{
    /**
     * @return Collection<array-key, ProductOptionValueInterface>
     */
    public function resolve(ProductInterface $product, ProductOptionInterface $productOption): Collection;
}

if (!interface_exists(\Sylius\Component\Product\Resolver\AvailableProductOptionValuesResolverInterface::class, false)) {
    class_alias(AvailableProductOptionValuesResolverInterface::class, \Sylius\Component\Product\Resolver\AvailableProductOptionValuesResolverInterface::class);
}
