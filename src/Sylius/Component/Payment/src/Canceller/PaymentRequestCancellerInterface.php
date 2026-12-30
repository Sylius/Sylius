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

namespace Sylius\Payment\Canceller;

interface PaymentRequestCancellerInterface
{
    public function cancelPaymentRequests(mixed $paymentId, string $paymentMethodCode): void;
}

if (!interface_exists(\Sylius\Component\Payment\Canceller\PaymentRequestCancellerInterface::class, false)) {
    class_alias(PaymentRequestCancellerInterface::class, \Sylius\Component\Payment\Canceller\PaymentRequestCancellerInterface::class);
}
