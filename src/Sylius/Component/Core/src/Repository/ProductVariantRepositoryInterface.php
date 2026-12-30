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

namespace Sylius\Core\Repository;

use Doctrine\ORM\QueryBuilder;
use Sylius\Component\Product\Repository\ProductVariantRepositoryInterface as BaseProductVariantRepositoryInterface;
use Sylius\Core\Model\CatalogPromotionInterface;
use Sylius\Core\Model\ProductVariantInterface;
use Sylius\Core\Model\TaxonInterface;

/**
 * @template T of ProductVariantInterface
 *
 * @extends BaseProductVariantRepositoryInterface<T>
 */
interface ProductVariantRepositoryInterface extends BaseProductVariantRepositoryInterface
{
    public function createInventoryListQueryBuilder(string $locale): QueryBuilder;

    /** @return T[] */
    public function findByTaxon(TaxonInterface $taxon): array;

    public function createCatalogPromotionListQueryBuilder(
        string $locale,
        CatalogPromotionInterface $catalogPromotion,
    ): QueryBuilder;

    public function countByProductOptionValueId(mixed $id): int;

    public function countTrackedOutOfStock(): int;
}

if (!interface_exists(\Sylius\Component\Core\Repository\ProductVariantRepositoryInterface::class, false)) {
    class_alias(ProductVariantRepositoryInterface::class, \Sylius\Component\Core\Repository\ProductVariantRepositoryInterface::class);
}
