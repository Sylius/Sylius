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

use Sylius\Core\Model\CustomerInterface;
use Sylius\Resource\Doctrine\Persistence\RepositoryInterface;

/**
 * @template T of CustomerInterface
 *
 * @extends RepositoryInterface<T>
 */
interface CustomerRepositoryInterface extends RepositoryInterface
{
    public function countCustomers(): int;

    public function countCustomersInPeriod(\DateTimeInterface $startDate, \DateTimeInterface $endDate): int;

    /**
     * @return array|CustomerInterface[]
     */
    public function findLatest(int $count): array;
}

if (!interface_exists(\Sylius\Component\Core\Repository\CustomerRepositoryInterface::class, false)) {
    class_alias(CustomerRepositoryInterface::class, \Sylius\Component\Core\Repository\CustomerRepositoryInterface::class);
}
