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

namespace Tests\Sylius\Payment\Symfony\Stub;

use Sylius\Payment\Attribute\AsNotifyPaymentProvider;
use Sylius\Payment\Model\Payment;
use Sylius\Payment\Model\PaymentInterface;
use Sylius\Payment\Model\PaymentMethodInterface;
use Sylius\Payment\Symfony\Provider\NotifyPaymentProviderInterface;
use Symfony\Component\HttpFoundation\Request;

#[AsNotifyPaymentProvider(priority: 15)]
final class NotifyPaymentProviderStub implements NotifyPaymentProviderInterface
{
    public function getPayment(Request $request, PaymentMethodInterface $paymentMethod): PaymentInterface
    {
        return new Payment();
    }

    public function supports(Request $request, PaymentMethodInterface $paymentMethod): bool
    {
        return true;
    }
}
