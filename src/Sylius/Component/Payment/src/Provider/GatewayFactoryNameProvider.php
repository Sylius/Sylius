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

use Sylius\Payment\Model\GatewayConfigInterface;
use Sylius\Payment\Model\PaymentMethodInterface;
use Sylius\Payment\Model\PaymentRequestInterface;

final class GatewayFactoryNameProvider implements GatewayFactoryNameProviderInterface
{
    public function provide(PaymentMethodInterface $paymentMethod): string
    {
        /** @var GatewayConfigInterface $gatewayConfig */
        $gatewayConfig = $paymentMethod->getGatewayConfig();

        return $gatewayConfig->getConfig()['factory'] ?? $gatewayConfig->getFactoryName();
    }

    public function provideFromPaymentRequest(PaymentRequestInterface $paymentRequest): string
    {
        /** @var PaymentMethodInterface $paymentMethod */
        $paymentMethod = $paymentRequest->getMethod();

        return $this->provide($paymentMethod);
    }
}

if (!class_exists(\Sylius\Bundle\PaymentBundle\Provider\GatewayFactoryNameProvider::class, false)) {
    class_alias(GatewayFactoryNameProvider::class, \Sylius\Bundle\PaymentBundle\Provider\GatewayFactoryNameProvider::class);
}
