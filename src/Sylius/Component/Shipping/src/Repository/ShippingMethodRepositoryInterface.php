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

namespace Sylius\Shipping\Repository;

use Sylius\Resource\Doctrine\Persistence\RepositoryInterface;
use Sylius\Shipping\Model\ShippingMethodInterface;

/**
 * @template T of ShippingMethodInterface
 *
 * @extends RepositoryInterface<T>
 */
interface ShippingMethodRepositoryInterface extends RepositoryInterface
{
    /**
     * @return ShippingMethodInterface[]
     */
    public function findByName(string $name, string $locale): array;

    /**
     * @return ShippingMethodInterface[]
     */
    public function findEnabledWithRules(): array;
}

if (!interface_exists(\Sylius\Component\Shipping\Repository\ShippingMethodRepositoryInterface::class, false)) {
    class_alias(ShippingMethodRepositoryInterface::class, \Sylius\Component\Shipping\Repository\ShippingMethodRepositoryInterface::class);
}
