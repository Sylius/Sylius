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
use Sylius\Component\Review\Model\ReviewInterface;
use Sylius\Core\Model\ChannelInterface;
use Sylius\Core\Model\ProductInterface;
use Sylius\Resource\Doctrine\Persistence\RepositoryInterface;

/**
 * @template T of ReviewInterface
 *
 * @extends RepositoryInterface<T>
 */
interface ProductReviewRepositoryInterface extends RepositoryInterface
{
    /**
     * @return array|ReviewInterface[]
     */
    public function findLatestByProductId(mixed $productId, int $count): array;

    /**
     * @return array|ReviewInterface[]
     */
    public function findAcceptedByProductSlugAndChannel(string $slug, string $locale, ChannelInterface $channel): array;

    public function countAcceptedByProduct(ProductInterface $product): int;

    public function createQueryBuilderByProductCode(string $locale, string $productCode): QueryBuilder;

    public function findOneByIdAndProductCode(mixed $id, string $productCode): ?ReviewInterface;

    public function countNew(): int;
}

if (!interface_exists(\Sylius\Component\Core\Repository\ProductReviewRepositoryInterface::class, false)) {
    class_alias(ProductReviewRepositoryInterface::class, \Sylius\Component\Core\Repository\ProductReviewRepositoryInterface::class);
}
