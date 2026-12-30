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

namespace Sylius\Customer\Repository;

use Sylius\Customer\Model\CustomerGroupInterface;
use Sylius\Resource\Doctrine\Persistence\RepositoryInterface;

/**
 * @template T of CustomerGroupInterface
 *
 * @extends RepositoryInterface<T>
 */
interface CustomerGroupRepositoryInterface extends RepositoryInterface
{
    /** @return iterable<T> */
    public function findByPhrase(string $phrase, ?int $limit = null): iterable;
}

if (!interface_exists(\Sylius\Component\Customer\Repository\CustomerGroupRepositoryInterface::class, false)) {
    class_alias(CustomerGroupRepositoryInterface::class, \Sylius\Component\Customer\Repository\CustomerGroupRepositoryInterface::class);
}
