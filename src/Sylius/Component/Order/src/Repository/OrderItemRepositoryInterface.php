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

namespace Sylius\Order\Repository;

use Sylius\Order\Model\OrderItemInterface;
use Sylius\Resource\Doctrine\Persistence\RepositoryInterface;

/**
 * @template T of OrderItemInterface
 *
 * @extends RepositoryInterface<T>
 */
interface OrderItemRepositoryInterface extends RepositoryInterface
{
    public function findOneByIdAndCartId(mixed $id, mixed $cartId): ?OrderItemInterface;

    public function findOneByIdAndCartTokenValue(mixed $id, mixed $tokenValue): ?OrderItemInterface;
}

if (!interface_exists(\Sylius\Component\Order\Repository\OrderItemRepositoryInterface::class, false)) {
    class_alias(OrderItemRepositoryInterface::class, \Sylius\Component\Order\Repository\OrderItemRepositoryInterface::class);
}
