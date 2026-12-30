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
use Sylius\Component\Shipping\Model\ShippingCategoryInterface;
use Sylius\Resource\Doctrine\Persistence\RepositoryInterface;

/**
 * @template T of ShippingCategoryInterface
 *
 * @extends RepositoryInterface<T>
 */
interface ShippingCategoryRepositoryInterface extends RepositoryInterface
{
    public function createListQueryBuilder(): QueryBuilder;
}

if (!interface_exists(\Sylius\Component\Core\Repository\ShippingCategoryRepositoryInterface::class, false)) {
    class_alias(ShippingCategoryRepositoryInterface::class, \Sylius\Component\Core\Repository\ShippingCategoryRepositoryInterface::class);
}
