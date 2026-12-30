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

namespace Sylius\Core\Payment\Remover;

use Sylius\Core\Model\OrderInterface;

interface OrderPaymentsRemoverInterface
{
    public function canRemovePayments(OrderInterface $order): bool;

    public function removePayments(OrderInterface $order): void;
}

if (!interface_exists(\Sylius\Component\Core\Payment\Remover\OrderPaymentsRemoverInterface::class, false)) {
    class_alias(OrderPaymentsRemoverInterface::class, \Sylius\Component\Core\Payment\Remover\OrderPaymentsRemoverInterface::class);
}
