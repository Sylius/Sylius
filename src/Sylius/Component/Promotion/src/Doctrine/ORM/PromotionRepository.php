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

namespace Sylius\Promotion\Doctrine\ORM;

use Doctrine\ORM\QueryBuilder;
use Sylius\Bundle\ResourceBundle\Doctrine\ORM\EntityRepository;
use Sylius\Promotion\Model\PromotionInterface;
use Sylius\Promotion\Repository\PromotionRepositoryInterface;

/**
 * @template T of PromotionInterface
 *
 * @implements PromotionRepositoryInterface<T>
 */
class PromotionRepository extends EntityRepository implements PromotionRepositoryInterface
{
    public function findActive(): array
    {
        return $this->filterByActive($this->createQueryBuilder('o'))
            ->addOrderBy('o.priority', 'desc')
            ->getQuery()
            ->getResult()
        ;
    }

    public function findByName(string $name): array
    {
        return $this->findBy(['name' => $name]);
    }

    protected function filterByActive(QueryBuilder $queryBuilder, ?\DateTimeInterface $date = null): QueryBuilder
    {
        return $queryBuilder
            ->andWhere('o.startsAt IS NULL OR o.startsAt < :date')
            ->andWhere('o.endsAt IS NULL OR o.endsAt > :date')
            ->setParameter('date', $date ?: new \DateTime())
        ;
    }
}

if (!class_exists(\Sylius\Bundle\PromotionBundle\Doctrine\ORM\PromotionRepository::class, false)) {
    class_alias(PromotionRepository::class, \Sylius\Bundle\PromotionBundle\Doctrine\ORM\PromotionRepository::class);
}
