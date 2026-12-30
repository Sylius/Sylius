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

namespace Sylius\Payment\Provider;

use Sylius\Payment\Model\PaymentMethodInterface;
use Sylius\Payment\Model\PaymentRequestInterface;

interface GatewayFactoryNameProviderInterface
{
    public function provide(PaymentMethodInterface $paymentMethod): string;

    public function provideFromPaymentRequest(PaymentRequestInterface $paymentRequest): string;
}

if (!interface_exists(\Sylius\Bundle\PaymentBundle\Provider\GatewayFactoryNameProviderInterface::class, false)) {
    class_alias(GatewayFactoryNameProviderInterface::class, \Sylius\Bundle\PaymentBundle\Provider\GatewayFactoryNameProviderInterface::class);
}
