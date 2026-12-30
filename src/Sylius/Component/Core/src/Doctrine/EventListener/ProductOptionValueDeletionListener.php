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

namespace Sylius\Core\Doctrine\EventListener;

use Sylius\Component\Product\Model\ProductOptionValueInterface;
use Sylius\Core\Exception\ResourceDeleteException;
use Sylius\Core\Model\ProductVariantInterface;
use Sylius\Core\Repository\ProductVariantRepositoryInterface;

final class ProductOptionValueDeletionListener
{
    /**
     * @param ProductVariantRepositoryInterface<ProductVariantInterface> $productVariantRepository
     */
    public function __construct(
        private ProductVariantRepositoryInterface $productVariantRepository,
    ) {
    }

    public function preRemove(ProductOptionValueInterface $optionValue): void
    {
        if ($this->productVariantRepository->countByProductOptionValueId($optionValue->getId()) > 0) {
            throw new ResourceDeleteException('product option value');
        }
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\EventListener\ProductOptionValueDeletionListener::class, false)) {
    class_alias(ProductOptionValueDeletionListener::class, \Sylius\Bundle\CoreBundle\EventListener\ProductOptionValueDeletionListener::class);
}
