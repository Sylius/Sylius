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

namespace Sylius\Core\Repository;

use Sylius\Component\Order\Model\OrderItemUnitInterface as BaseOrderItemUnitInterface;
use Sylius\Core\Model\CustomerInterface;
use Sylius\Core\Model\OrderItemUnitInterface;
use Sylius\Resource\Doctrine\Persistence\RepositoryInterface;

/**
 * @template T of OrderItemUnitInterface
 *
 * @extends RepositoryInterface<T>
 */
interface OrderItemUnitRepositoryInterface extends RepositoryInterface
{
    public function findOneByCustomer(mixed $id, CustomerInterface $customer): ?OrderItemUnitInterface;

    /**
     * @param BaseOrderItemUnitInterface[] $orderItemUnits
     */
    public function preloadAdjustments(array $orderItemUnits): void;
}

if (!interface_exists(\Sylius\Component\Core\Repository\OrderItemUnitRepositoryInterface::class, false)) {
    class_alias(OrderItemUnitRepositoryInterface::class, \Sylius\Component\Core\Repository\OrderItemUnitRepositoryInterface::class);
}
