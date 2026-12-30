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

interface DefaultActionProviderInterface
{
    public function getAction(PaymentRequestInterface $paymentRequest): string;

    public function getActionFromPaymentMethodCode(string $paymentMethodCode, ?string $defaultAction = null): string;

    public function getActionFromPaymentMethod(PaymentMethodInterface $paymentMethod, ?string $defaultAction = null): string;
}

if (!interface_exists(\Sylius\Bundle\PaymentBundle\Provider\DefaultActionProviderInterface::class, false)) {
    class_alias(DefaultActionProviderInterface::class, \Sylius\Bundle\PaymentBundle\Provider\DefaultActionProviderInterface::class);
}
