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

namespace Sylius\Product\Doctrine\ORM;

use Sylius\Bundle\ResourceBundle\Doctrine\ORM\EntityRepository;
use Sylius\Product\Model\ProductAssociationInterface;
use Sylius\Product\Repository\ProductAssociationRepositoryInterface;

/**
 * @template T of ProductAssociationInterface
 *
 * @implements ProductAssociationRepositoryInterface<T>
 */
class ProductAssociationRepository extends EntityRepository implements ProductAssociationRepositoryInterface
{
}

if (!class_exists(\Sylius\Bundle\ProductBundle\Doctrine\ORM\ProductAssociationRepository::class, false)) {
    class_alias(ProductAssociationRepository::class, \Sylius\Bundle\ProductBundle\Doctrine\ORM\ProductAssociationRepository::class);
}
