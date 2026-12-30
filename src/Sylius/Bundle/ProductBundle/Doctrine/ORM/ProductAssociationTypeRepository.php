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

namespace Sylius\Bundle\ProductBundle\Doctrine\ORM;

class_exists(\Sylius\Product\Doctrine\ORM\ProductAssociationTypeRepository::class);

if (false) {
    /**
     * @deprecated since Sylius 2.4, use "\Sylius\Product\Doctrine\ORM\ProductAssociationTypeRepository" instead.
     *
     * @template T of \Sylius\Product\Model\ProductAssociationTypeInterface
     *
     * @extends \Sylius\Product\Doctrine\ORM\ProductAssociationTypeRepository<T>
     */
    class ProductAssociationTypeRepository extends \Sylius\Product\Doctrine\ORM\ProductAssociationTypeRepository
    {
    }
}
