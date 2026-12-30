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

use Sylius\Payment\Command\PaymentRequestHashAwareInterface;
use Sylius\Payment\Model\PaymentRequestInterface;

interface PaymentRequestProviderInterface
{
    public function provide(PaymentRequestHashAwareInterface $command): PaymentRequestInterface;
}

if (!interface_exists(\Sylius\Bundle\PaymentBundle\Provider\PaymentRequestProviderInterface::class, false)) {
    class_alias(PaymentRequestProviderInterface::class, \Sylius\Bundle\PaymentBundle\Provider\PaymentRequestProviderInterface::class);
}
