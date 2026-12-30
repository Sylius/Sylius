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

namespace Sylius\Payment\Symfony\Provider;

use Sylius\Payment\Model\PaymentInterface;
use Sylius\Payment\Model\PaymentMethodInterface;
use Symfony\Component\HttpFoundation\Request;

interface NotifyPaymentProviderInterface
{
    public function getPayment(Request $request, PaymentMethodInterface $paymentMethod): PaymentInterface;

    public function supports(Request $request, PaymentMethodInterface $paymentMethod): bool;
}

if (!interface_exists(\Sylius\Bundle\PaymentBundle\Provider\NotifyPaymentProviderInterface::class, false)) {
    class_alias(NotifyPaymentProviderInterface::class, \Sylius\Bundle\PaymentBundle\Provider\NotifyPaymentProviderInterface::class);
}
