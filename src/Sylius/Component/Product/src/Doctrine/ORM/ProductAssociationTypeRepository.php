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

use Doctrine\ORM\Query\Expr\Join;
use Doctrine\ORM\QueryBuilder;
use Sylius\Bundle\ResourceBundle\Doctrine\ORM\EntityRepository;
use Sylius\Product\Model\ProductAssociationTypeInterface;
use Sylius\Product\Repository\ProductAssociationTypeRepositoryInterface;

/**
 * @template T of ProductAssociationTypeInterface
 *
 * @implements ProductAssociationTypeRepositoryInterface<T>
 */
class ProductAssociationTypeRepository extends EntityRepository implements ProductAssociationTypeRepositoryInterface
{
    public function createListQueryBuilder(string $locale): QueryBuilder
    {
        return $this->createQueryBuilder('o')
            ->addSelect('translation')
            ->leftJoin('o.translations', 'translation', Join::WITH, 'translation.locale = :locale')
            ->setParameter('locale', $locale)
        ;
    }

    public function findByName(string $name, string $locale): array
    {
        return $this->createQueryBuilder('o')
            ->innerJoin('o.translations', 'translation')
            ->andWhere('translation.name = :name')
            ->andWhere('translation.locale = :locale')
            ->setParameter('name', $name)
            ->setParameter('locale', $locale)
            ->getQuery()
            ->getResult()
        ;
    }
}

if (!class_exists(\Sylius\Bundle\ProductBundle\Doctrine\ORM\ProductAssociationTypeRepository::class, false)) {
    class_alias(ProductAssociationTypeRepository::class, \Sylius\Bundle\ProductBundle\Doctrine\ORM\ProductAssociationTypeRepository::class);
}
