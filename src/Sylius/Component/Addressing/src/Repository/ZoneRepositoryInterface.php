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

namespace Sylius\Addressing\Repository;

use Doctrine\ORM\QueryBuilder;
use Sylius\Addressing\Model\AddressInterface;
use Sylius\Addressing\Model\ZoneInterface;
use Sylius\Resource\Doctrine\Persistence\RepositoryInterface;

/**
 * @template T of ZoneInterface
 *
 * @extends RepositoryInterface<T>
 */
interface ZoneRepositoryInterface extends RepositoryInterface
{
    public function findOneByAddressAndType(AddressInterface $address, string $type, ?string $scope = null): ?ZoneInterface;

    /** @return ZoneInterface[] */
    public function findByAddress(AddressInterface $address, ?string $scope = null): array;

    public function createByAddressQueryBuilder(AddressInterface $address, ?string $scope = null): QueryBuilder;

    /**
     * @param array<ZoneInterface> $members
     *
     * @return array<ZoneInterface>
     */
    public function findByMembers(array $members, ?string $scope = null): array;
}

if (!interface_exists(\Sylius\Component\Addressing\Repository\ZoneRepositoryInterface::class, false)) {
    class_alias(ZoneRepositoryInterface::class, \Sylius\Component\Addressing\Repository\ZoneRepositoryInterface::class);
}
