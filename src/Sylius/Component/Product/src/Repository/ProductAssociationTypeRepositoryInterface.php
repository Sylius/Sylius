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

namespace Sylius\Product\Repository;

use Doctrine\ORM\QueryBuilder;
use Sylius\Product\Model\ProductAssociationTypeInterface;
use Sylius\Resource\Doctrine\Persistence\RepositoryInterface;

/**
 * @template T of ProductAssociationTypeInterface
 *
 * @extends RepositoryInterface<T>
 */
interface ProductAssociationTypeRepositoryInterface extends RepositoryInterface
{
    public function createListQueryBuilder(string $locale): QueryBuilder;

    /**
     * @return array|ProductAssociationTypeInterface[]
     */
    public function findByName(string $name, string $locale): array;
}

if (!interface_exists(\Sylius\Component\Product\Repository\ProductAssociationTypeRepositoryInterface::class, false)) {
    class_alias(ProductAssociationTypeRepositoryInterface::class, \Sylius\Component\Product\Repository\ProductAssociationTypeRepositoryInterface::class);
}
