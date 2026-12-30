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
use Sylius\Component\Product\Repository\ProductRepositoryInterface as BaseProductRepositoryInterface;
use Sylius\Core\Model\ChannelInterface;
use Sylius\Core\Model\ProductInterface;
use Sylius\Core\Model\TaxonInterface;

/**
 * @template T of ProductInterface
 *
 * @extends BaseProductRepositoryInterface<T>
 */
interface ProductRepositoryInterface extends BaseProductRepositoryInterface
{
    public function createListQueryBuilder(string $locale, mixed $taxonId = null): QueryBuilder;

    /** @param array<string, string> $sorting */
    public function createShopListQueryBuilder(
        ChannelInterface $channel,
        TaxonInterface $taxon,
        string $locale,
        array $sorting = [],
        bool $includeAllDescendants = false,
    ): QueryBuilder;

    /** @return T[] */
    public function findLatestByChannel(ChannelInterface $channel, string $locale, int $count): array;

    public function findOneByChannelAndSlug(ChannelInterface $channel, string $locale, string $slug): ?ProductInterface;

    public function findOneByChannelAndCode(ChannelInterface $channel, string $code): ?ProductInterface;

    public function findOneByCode(string $code): ?ProductInterface;

    /** @return T[] */
    public function findByTaxon(TaxonInterface $taxon): array;

    /**
     * @param array<array-key, mixed> $ids
     *
     * @return T[]
     */
    public function findByProductTaxonIds(array $ids): array;

    public function findOneByChannelAndCodeWithAvailableAssociations(ChannelInterface $channel, string $code): ?ProductInterface;
}

if (!interface_exists(\Sylius\Component\Core\Repository\ProductRepositoryInterface::class, false)) {
    class_alias(ProductRepositoryInterface::class, \Sylius\Component\Core\Repository\ProductRepositoryInterface::class);
}
