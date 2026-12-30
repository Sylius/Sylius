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

namespace Sylius\Payment\CommandProvider;

use Sylius\Payment\Model\PaymentRequestInterface;

interface PaymentRequestCommandProviderInterface
{
    public function supports(PaymentRequestInterface $paymentRequest): bool;

    public function provide(PaymentRequestInterface $paymentRequest): object;
}

if (!interface_exists(\Sylius\Bundle\PaymentBundle\CommandProvider\PaymentRequestCommandProviderInterface::class, false)) {
    class_alias(PaymentRequestCommandProviderInterface::class, \Sylius\Bundle\PaymentBundle\CommandProvider\PaymentRequestCommandProviderInterface::class);
}
