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

use Doctrine\ORM\QueryBuilder;
use Sylius\Bundle\ResourceBundle\Doctrine\ORM\EntityRepository;
use Sylius\Component\Shipping\Model\ShippingCategoryInterface;
use Sylius\Core\Repository\ShippingCategoryRepositoryInterface;

/**
 * @template T of ShippingCategoryInterface
 *
 * @implements ShippingCategoryRepositoryInterface<T>
 */
class ShippingCategoryRepository extends EntityRepository implements ShippingCategoryRepositoryInterface
{
    public function createListQueryBuilder(): QueryBuilder
    {
        return $this->createQueryBuilder('o');
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\Doctrine\ORM\ShippingCategoryRepository::class, false)) {
    class_alias(ShippingCategoryRepository::class, \Sylius\Bundle\CoreBundle\Doctrine\ORM\ShippingCategoryRepository::class);
}
