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

namespace Sylius\Payment\Repository;

use Sylius\Payment\Model\PaymentMethodInterface;
use Sylius\Resource\Doctrine\Persistence\RepositoryInterface;

/**
 * @template T of PaymentMethodInterface
 *
 * @extends RepositoryInterface<T>
 */
interface PaymentMethodRepositoryInterface extends RepositoryInterface
{
    /**
     * @return PaymentMethodInterface[]
     */
    public function findByName(string $name, string $locale): array;

    public function countByGatewayFactoryName(string $factoryName): int;
}

if (!interface_exists(\Sylius\Component\Payment\Repository\PaymentMethodRepositoryInterface::class, false)) {
    class_alias(PaymentMethodRepositoryInterface::class, \Sylius\Component\Payment\Repository\PaymentMethodRepositoryInterface::class);
}
