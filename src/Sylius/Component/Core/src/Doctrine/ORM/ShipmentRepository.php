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
use Sylius\Core\Model\ChannelInterface;
use Sylius\Core\Model\CustomerInterface;
use Sylius\Core\Model\ShipmentInterface;
use Sylius\Core\Repository\ShipmentRepositoryInterface;

/**
 * @template T of ShipmentInterface
 *
 * @implements ShipmentRepositoryInterface<T>
 */
class ShipmentRepository extends EntityRepository implements ShipmentRepositoryInterface
{
    public function createListQueryBuilder(): QueryBuilder
    {
        return $this->createQueryBuilder('o')
            ->andWhere('o.state != :state')
            ->setParameter('state', ShipmentInterface::STATE_CART)
        ;
    }

    public function findOneByOrderId(mixed $shipmentId, mixed $orderId): ?ShipmentInterface
    {
        return $this->createQueryBuilder('o')
            ->andWhere('o.id = :shipmentId')
            ->andWhere('o.order = :orderId')
            ->setParameter('shipmentId', $shipmentId)
            ->setParameter('orderId', $orderId)
            ->getQuery()
            ->getOneOrNullResult()
        ;
    }

    public function findOneByOrderTokenAndChannel(mixed $shipmentId, string $tokenValue, ChannelInterface $channel): ?ShipmentInterface
    {
        return $this->createQueryBuilder('o')
            ->innerJoin('o.order', 'orders')
            ->andWhere('o.id = :shipmentId')
            ->andWhere('orders.tokenValue = :tokenValue')
            ->andWhere('orders.channel = :channel')
            ->setParameter('shipmentId', $shipmentId)
            ->setParameter('tokenValue', $tokenValue)
            ->setParameter('channel', $channel)
            ->getQuery()
            ->getOneOrNullResult()
        ;
    }

    public function findOneByCustomer(mixed $id, CustomerInterface $customer): ?ShipmentInterface
    {
        return $this->createQueryBuilder('o')
            ->innerJoin('o.order', 'ord')
            ->innerJoin('ord.customer', 'customer')
            ->andWhere('o.id = :id')
            ->andWhere('customer = :customer')
            ->setParameter('id', $id)
            ->setParameter('customer', $customer)
            ->getQuery()
            ->getOneOrNullResult()
        ;
    }

    public function findOneByCustomerAndOrderToken(mixed $id, CustomerInterface $customer, string $token): ?ShipmentInterface
    {
        return $this->createQueryBuilder('o')
            ->innerJoin('o.order', 'ord')
            ->innerJoin('ord.customer', 'customer')
            ->andWhere('o.id = :id')
            ->andWhere('customer = :customer')
            ->andWhere('ord.tokenValue = :token')
            ->setParameter('id', $id)
            ->setParameter('customer', $customer)
            ->setParameter('token', $token)
            ->getQuery()
            ->getOneOrNullResult()
        ;
    }

    public function findByName(string $name, string $locale): array
    {
        return $this->createQueryBuilder('o')
            ->innerJoin('o.translations', 'translation')
            ->andWhere('translation.name = :name')
            ->andWhere('translation.locale = :locale')
            ->setParameter('name', $name)
            ->setParameter('localeCode', $locale)
            ->getQuery()
            ->getResult()
        ;
    }

    public function countReadyByChannel(ChannelInterface $channel): int
    {
        return $this->createQueryBuilder('o')
            ->select('COUNT(o.id)')
            ->innerJoin('o.order', 'orders')
            ->andWhere('o.state = :state')
            ->andWhere('orders.channel = :channel')
            ->setParameter('state', ShipmentInterface::STATE_READY)
            ->setParameter('channel', $channel)
            ->getQuery()
            ->getSingleScalarResult()
        ;
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\Doctrine\ORM\ShipmentRepository::class, false)) {
    class_alias(ShipmentRepository::class, \Sylius\Bundle\CoreBundle\Doctrine\ORM\ShipmentRepository::class);
}
