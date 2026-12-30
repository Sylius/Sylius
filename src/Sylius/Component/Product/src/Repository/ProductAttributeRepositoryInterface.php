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
use Sylius\Product\Model\ProductAttributeInterface;
use Sylius\Resource\Doctrine\Persistence\RepositoryInterface;

/**
 * @template T of ProductAttributeInterface
 *
 * @extends RepositoryInterface<T>
 */
interface ProductAttributeRepositoryInterface extends RepositoryInterface
{
    public function createListQueryBuilder(string $locale): QueryBuilder;
}

if (!interface_exists(\Sylius\Component\Product\Repository\ProductAttributeRepositoryInterface::class, false)) {
    class_alias(ProductAttributeRepositoryInterface::class, \Sylius\Component\Product\Repository\ProductAttributeRepositoryInterface::class);
}
