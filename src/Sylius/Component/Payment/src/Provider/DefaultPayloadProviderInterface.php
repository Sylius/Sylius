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

use Sylius\Payment\Model\PaymentRequestInterface;

interface DefaultPayloadProviderInterface
{
    public function getPayload(PaymentRequestInterface $paymentRequest): mixed;
}

if (!interface_exists(\Sylius\Bundle\PaymentBundle\Provider\DefaultPayloadProviderInterface::class, false)) {
    class_alias(DefaultPayloadProviderInterface::class, \Sylius\Bundle\PaymentBundle\Provider\DefaultPayloadProviderInterface::class);
}
