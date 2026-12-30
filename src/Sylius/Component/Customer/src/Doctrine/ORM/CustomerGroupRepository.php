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

namespace Sylius\Customer\Doctrine\ORM;

use Sylius\Bundle\ResourceBundle\Doctrine\ORM\EntityRepository;
use Sylius\Customer\Model\CustomerGroupInterface;
use Sylius\Customer\Repository\CustomerGroupRepositoryInterface;

/**
 * @template T of CustomerGroupInterface
 *
 * @implements CustomerGroupRepositoryInterface<T>
 */
class CustomerGroupRepository extends EntityRepository implements CustomerGroupRepositoryInterface
{
    /** @return iterable<T> */
    public function findByPhrase(string $phrase, ?int $limit = null): iterable
    {
        $expr = $this->getEntityManager()->getExpressionBuilder();

        return $this->createQueryBuilder('o')
            ->andWhere($expr->orX(
                'o.code LIKE :phrase',
                'o.name LIKE :phrase',
            ))
            ->setParameter('phrase', '%' . $phrase . '%')
            ->addOrderBy('o.name', 'ASC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult()
        ;
    }
}

if (!class_exists(\Sylius\Bundle\CustomerBundle\Doctrine\ORM\CustomerGroupRepository::class, false)) {
    class_alias(CustomerGroupRepository::class, \Sylius\Bundle\CustomerBundle\Doctrine\ORM\CustomerGroupRepository::class);
}
