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

use Sylius\Payment\Model\PaymentRequestInterface;

interface FinalizedPaymentRequestCheckerInterface
{
    public function isFinal(PaymentRequestInterface $paymentRequest): bool;
}

if (!interface_exists(\Sylius\Bundle\PaymentBundle\Checker\FinalizedPaymentRequestCheckerInterface::class, false)) {
    class_alias(FinalizedPaymentRequestCheckerInterface::class, \Sylius\Bundle\PaymentBundle\Checker\FinalizedPaymentRequestCheckerInterface::class);
}
