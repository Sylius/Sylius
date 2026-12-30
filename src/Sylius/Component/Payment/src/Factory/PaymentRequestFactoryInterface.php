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

namespace Sylius\Payment\Factory;

use Sylius\Payment\Model\PaymentInterface;
use Sylius\Payment\Model\PaymentMethodInterface;
use Sylius\Payment\Model\PaymentRequestInterface;
use Sylius\Resource\Factory\FactoryInterface;

/**
 * @template T of PaymentRequestInterface
 *
 * @extends FactoryInterface<T>
 */
interface PaymentRequestFactoryInterface extends FactoryInterface
{
    public function create(PaymentInterface $payment, PaymentMethodInterface $paymentMethod): PaymentRequestInterface;

    public function createFromPaymentRequest(PaymentRequestInterface $paymentRequest): PaymentRequestInterface;
}

if (!interface_exists(\Sylius\Component\Payment\Factory\PaymentRequestFactoryInterface::class, false)) {
    class_alias(PaymentRequestFactoryInterface::class, \Sylius\Component\Payment\Factory\PaymentRequestFactoryInterface::class);
}
