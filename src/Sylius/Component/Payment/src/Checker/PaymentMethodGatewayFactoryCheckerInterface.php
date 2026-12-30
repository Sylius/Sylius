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

namespace Sylius\Payment\Checker;

interface PaymentMethodGatewayFactoryCheckerInterface
{
    public function hasPaymentMethodWithGatewayFactory(string $factoryName): bool;
}

if (!interface_exists(\Sylius\Component\Payment\Checker\PaymentMethodGatewayFactoryCheckerInterface::class, false)) {
    class_alias(PaymentMethodGatewayFactoryCheckerInterface::class, \Sylius\Component\Payment\Checker\PaymentMethodGatewayFactoryCheckerInterface::class);
}
