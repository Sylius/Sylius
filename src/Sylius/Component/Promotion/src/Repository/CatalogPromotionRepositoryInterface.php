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

namespace Sylius\Promotion\Repository;

use Sylius\Promotion\Criteria\CriteriaInterface;
use Sylius\Promotion\Model\CatalogPromotionInterface;
use Sylius\Resource\Doctrine\Persistence\RepositoryInterface;

/**
 * @template T of CatalogPromotionInterface
 *
 * @extends RepositoryInterface<T>
 */
interface CatalogPromotionRepositoryInterface extends RepositoryInterface
{
    /**
     * @param iterable|CriteriaInterface[] $criteria
     *
     * @return T[]
     */
    public function findByCriteria(iterable $criteria): array;
}

if (!interface_exists(\Sylius\Component\Promotion\Repository\CatalogPromotionRepositoryInterface::class, false)) {
    class_alias(CatalogPromotionRepositoryInterface::class, \Sylius\Component\Promotion\Repository\CatalogPromotionRepositoryInterface::class);
}
