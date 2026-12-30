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

use Sylius\Component\Order\Repository\OrderItemRepositoryInterface as BaseOrderItemRepositoryInterface;
use Sylius\Core\Model\CustomerInterface;
use Sylius\Core\Model\OrderItemInterface;

/**
 * @template T of OrderItemInterface
 *
 * @extends BaseOrderItemRepositoryInterface<T>
 */
interface OrderItemRepositoryInterface extends BaseOrderItemRepositoryInterface
{
    public function findOneByIdAndCustomer(mixed $id, CustomerInterface $customer): ?OrderItemInterface;

    public function findOneByIdAndOrderTokenValue(int $id, string $tokenValue): ?OrderItemInterface;
}

if (!interface_exists(\Sylius\Component\Core\Repository\OrderItemRepositoryInterface::class, false)) {
    class_alias(OrderItemRepositoryInterface::class, \Sylius\Component\Core\Repository\OrderItemRepositoryInterface::class);
}
