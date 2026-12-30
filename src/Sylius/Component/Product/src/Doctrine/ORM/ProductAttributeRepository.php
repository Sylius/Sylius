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
use Sylius\Product\Model\ProductAttributeInterface;
use Sylius\Product\Repository\ProductAttributeRepositoryInterface;

/**
 * @template T of ProductAttributeInterface
 *
 * @implements ProductAttributeRepositoryInterface<T>
 */
class ProductAttributeRepository extends EntityRepository implements ProductAttributeRepositoryInterface
{
    public function createListQueryBuilder(string $locale): QueryBuilder
    {
        return $this->createQueryBuilder('o')
            ->addSelect('translation')
            ->leftJoin('o.translations', 'translation', Join::WITH, 'translation.locale = :locale')
            ->setParameter('locale', $locale)
        ;
    }
}

if (!class_exists(\Sylius\Bundle\ProductBundle\Doctrine\ORM\ProductAttributeRepository::class, false)) {
    class_alias(ProductAttributeRepository::class, \Sylius\Bundle\ProductBundle\Doctrine\ORM\ProductAttributeRepository::class);
}
