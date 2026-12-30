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
use Sylius\Resource\Factory\FactoryInterface;

/**
 * @template T of PaymentInterface
 *
 * @extends FactoryInterface<T>
 */
interface PaymentFactoryInterface extends FactoryInterface
{
    public function createWithAmountAndCurrencyCode(int $amount, string $currency): PaymentInterface;
}

if (!interface_exists(\Sylius\Component\Payment\Factory\PaymentFactoryInterface::class, false)) {
    class_alias(PaymentFactoryInterface::class, \Sylius\Component\Payment\Factory\PaymentFactoryInterface::class);
}
