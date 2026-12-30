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

namespace Sylius\Payment\Resolver;

use Sylius\Payment\Model\PaymentInterface;
use Sylius\Payment\Model\PaymentMethodInterface;

interface DefaultPaymentMethodResolverInterface
{
    public function getDefaultPaymentMethod(PaymentInterface $payment): PaymentMethodInterface;
}

if (!interface_exists(\Sylius\Component\Payment\Resolver\DefaultPaymentMethodResolverInterface::class, false)) {
    class_alias(DefaultPaymentMethodResolverInterface::class, \Sylius\Component\Payment\Resolver\DefaultPaymentMethodResolverInterface::class);
}
