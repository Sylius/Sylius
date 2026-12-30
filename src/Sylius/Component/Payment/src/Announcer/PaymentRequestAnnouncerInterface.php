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

namespace Sylius\Payment\Announcer;

use Sylius\Payment\Model\PaymentRequestInterface;

interface PaymentRequestAnnouncerInterface
{
    public function dispatchPaymentRequestCommand(PaymentRequestInterface $paymentRequest): void;
}

if (!interface_exists(\Sylius\Bundle\PaymentBundle\Announcer\PaymentRequestAnnouncerInterface::class, false)) {
    class_alias(PaymentRequestAnnouncerInterface::class, \Sylius\Bundle\PaymentBundle\Announcer\PaymentRequestAnnouncerInterface::class);
}
