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

namespace Sylius\Core\Doctrine\ORM;

use Doctrine\ORM\Query\Expr\Join;
use Doctrine\ORM\QueryBuilder;
use Sylius\Bundle\ProductBundle\Doctrine\ORM\ProductVariantRepository as BaseProductVariantRepository;
use Sylius\Core\Model\CatalogPromotionInterface;
use Sylius\Core\Model\ProductVariantInterface;
use Sylius\Core\Model\TaxonInterface;
use Sylius\Core\Repository\ProductVariantRepositoryInterface;

/**
 * @template T of ProductVariantInterface
 *
 * @extends BaseProductVariantRepository<T>
 *
 * @implements ProductVariantRepositoryInterface<T>
 */
class ProductVariantRepository extends BaseProductVariantRepository implements ProductVariantRepositoryInterface
{
    public function createInventoryListQueryBuilder(string $locale): QueryBuilder
    {
        return $this->createQueryBuilder('o')
            ->addSelect('translation', 'product', 'productTranslation')
            ->leftJoin('o.translations', 'translation', 'WITH', 'translation.locale = :locale')
            ->innerJoin('o.product', 'product')
            ->leftJoin('product.translations', 'productTranslation', 'WITH', 'productTranslation.locale = :locale')
            ->andWhere('o.tracked = :tracked')
            ->setParameter('locale', $locale)
            ->setParameter('tracked', true)
        ;
    }

    public function findByTaxon(TaxonInterface $taxon): array
    {
        return $this
            ->createQueryBuilder('variant')
            ->innerJoin('variant.product', 'product')
            ->innerJoin('product.productTaxons', 'productTaxon')
            ->andWhere('productTaxon.taxon = :taxon')
            ->setParameter('taxon', $taxon)
            ->getQuery()
            ->getResult()
        ;
    }

    public function createCatalogPromotionListQueryBuilder(
        string $locale,
        CatalogPromotionInterface $catalogPromotion,
    ): QueryBuilder {
        return $this->createQueryBuilder('o')
            ->leftJoin('o.translations', 'translation', 'WITH', 'translation.locale = :locale')
            ->leftJoin('o.channelPricings', 'channelPricing')
            ->innerJoin('channelPricing.appliedPromotions', 'appliedPromotion', 'WITH', 'appliedPromotion = :catalogPromotion')
            ->setParameter('catalogPromotion', $catalogPromotion)
            ->setParameter('locale', $locale)
        ;
    }

    public function countByProductOptionValueId(mixed $id): int
    {
        return (int) $this->createQueryBuilder('o')
            ->select('COUNT(o.id)')
            ->innerJoin('o.optionValues', 'optionValue', Join::WITH, 'optionValue.id = :id')
            ->setParameter('id', $id)
            ->getQuery()
            ->getSingleScalarResult()
        ;
    }

    public function countTrackedOutOfStock(): int
    {
        return $this->createQueryBuilder('o')
            ->select('COUNT(o.id)')
            ->andWhere('o.tracked = :tracked')
            ->andWhere('o.onHand = :onHand')
            ->setParameter('tracked', true)
            ->setParameter('onHand', 0)
            ->getQuery()
            ->getSingleScalarResult()
        ;
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\Doctrine\ORM\ProductVariantRepository::class, false)) {
    class_alias(ProductVariantRepository::class, \Sylius\Bundle\CoreBundle\Doctrine\ORM\ProductVariantRepository::class);
}
