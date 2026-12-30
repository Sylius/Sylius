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

namespace Sylius\Core\Factory;

use Sylius\Core\Model\PaymentMethodInterface;
use Sylius\Resource\Factory\FactoryInterface;

/**
 * @template T of PaymentMethodInterface
 *
 * @extends FactoryInterface<T>
 */
interface PaymentMethodFactoryInterface extends FactoryInterface
{
    public function createWithGateway(string $gatewayFactory): PaymentMethodInterface;
}

if (!interface_exists(\Sylius\Component\Core\Factory\PaymentMethodFactoryInterface::class, false)) {
    class_alias(PaymentMethodFactoryInterface::class, \Sylius\Component\Core\Factory\PaymentMethodFactoryInterface::class);
}
