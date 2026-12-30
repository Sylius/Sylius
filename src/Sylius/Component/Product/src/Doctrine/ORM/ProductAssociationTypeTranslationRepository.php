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
use Sylius\Product\Model\ProductAssociationTypeTranslationInterface;
use Sylius\Product\Repository\ProductAssociationTypeTranslationRepositoryInterface;

/**
 * @template T of ProductAssociationTypeTranslationInterface
 *
 * @implements ProductAssociationTypeTranslationRepositoryInterface<T>
 */
class ProductAssociationTypeTranslationRepository extends EntityRepository implements ProductAssociationTypeTranslationRepositoryInterface
{
}

if (!class_exists(\Sylius\Bundle\ProductBundle\Doctrine\ORM\ProductAssociationTypeTranslationRepository::class, false)) {
    class_alias(ProductAssociationTypeTranslationRepository::class, \Sylius\Bundle\ProductBundle\Doctrine\ORM\ProductAssociationTypeTranslationRepository::class);
}
