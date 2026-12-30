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
use Sylius\Product\Repository\ProductVariantRepositoryInterface;

final class DefaultProductVariantResolver implements ProductVariantResolverInterface
{
    public function __construct(private readonly ProductVariantRepositoryInterface $productVariantRepository)
    {
    }

    public function getVariant(ProductInterface $subject): ?ProductVariantInterface
    {
        if (null !== $subject->getId()) {
            /** @var ProductVariantInterface[] $productVariants */
            $productVariants = $this->productVariantRepository->findBy(
                [
                    'product' => $subject,
                    'enabled' => true,
                ],
                [
                    'position' => 'ASC',
                    'id' => 'ASC',
                ],
                1,
            );

            return $productVariants[0] ?? null;
        }

        if ($subject->getEnabledVariants()->isEmpty()) {
            return null;
        }

        return $subject->getEnabledVariants()->first();
    }
}

if (!class_exists(\Sylius\Component\Product\Resolver\DefaultProductVariantResolver::class, false)) {
    class_alias(DefaultProductVariantResolver::class, \Sylius\Component\Product\Resolver\DefaultProductVariantResolver::class);
}
