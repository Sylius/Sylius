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

use Doctrine\ORM\QueryBuilder;
use Sylius\Component\Payment\Repository\PaymentMethodRepositoryInterface as BasePaymentMethodRepositoryInterface;
use Sylius\Core\Model\ChannelInterface;
use Sylius\Core\Model\PaymentMethodInterface;

/**
 * @template T of PaymentMethodInterface
 *
 * @extends BasePaymentMethodRepositoryInterface<T>
 */
interface PaymentMethodRepositoryInterface extends BasePaymentMethodRepositoryInterface
{
    public function createListQueryBuilder(string $locale): QueryBuilder;

    /** @return T[] */
    public function findEnabledForChannel(ChannelInterface $channel): array;
}

if (!interface_exists(\Sylius\Component\Core\Repository\PaymentMethodRepositoryInterface::class, false)) {
    class_alias(PaymentMethodRepositoryInterface::class, \Sylius\Component\Core\Repository\PaymentMethodRepositoryInterface::class);
}
