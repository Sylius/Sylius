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

use Sylius\Bundle\ResourceBundle\Doctrine\ORM\EntityRepository;
use Sylius\Component\Order\Model\OrderItemUnitInterface as BaseOrderItemUnitInterface;
use Sylius\Core\Model\CustomerInterface;
use Sylius\Core\Model\OrderItemUnitInterface;
use Sylius\Core\Repository\OrderItemUnitRepositoryInterface;

/**
 * @template T of OrderItemUnitInterface
 *
 * @implements OrderItemUnitRepositoryInterface<T>
 */
class OrderItemUnitRepository extends EntityRepository implements OrderItemUnitRepositoryInterface
{
    public function findOneByCustomer(mixed $id, CustomerInterface $customer): ?OrderItemUnitInterface
    {
        return $this->createQueryBuilder('o')
            ->innerJoin('o.orderItem', 'orderItem')
            ->innerJoin('orderItem.order', 'ord')
            ->innerJoin('ord.customer', 'customer')
            ->andWhere('o.id = :id')
            ->andWhere('customer = :customer')
            ->setParameter('id', $id)
            ->setParameter('customer', $customer)
            ->getQuery()
            ->getOneOrNullResult()
        ;
    }

    /**
     * @param BaseOrderItemUnitInterface[] $orderItemUnits
     */
    public function preloadAdjustments(array $orderItemUnits): void
    {
        if ([] === $orderItemUnits) {
            return;
        }

        $this->createQueryBuilder('o')
            ->addSelect('adjustment')
            ->leftJoin('o.adjustments', 'adjustment')
            ->andWhere('o IN (:orderItemUnits)')
            ->setParameter('orderItemUnits', $orderItemUnits)
            ->getQuery()
            ->getResult()
        ;
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\Doctrine\ORM\OrderItemUnitRepository::class, false)) {
    class_alias(OrderItemUnitRepository::class, \Sylius\Bundle\CoreBundle\Doctrine\ORM\OrderItemUnitRepository::class);
}
