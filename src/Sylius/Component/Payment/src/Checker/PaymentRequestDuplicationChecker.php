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
use Sylius\Payment\Repository\PaymentRequestRepositoryInterface;

final class PaymentRequestDuplicationChecker implements PaymentRequestDuplicationCheckerInterface
{
    /** @param PaymentRequestRepositoryInterface<PaymentRequestInterface> $paymentRequestRepository */
    public function __construct(private PaymentRequestRepositoryInterface $paymentRequestRepository)
    {
    }

    public function hasDuplicates(PaymentRequestInterface $paymentRequest): bool
    {
        return $this->paymentRequestRepository->duplicateExists($paymentRequest);
    }
}

if (!class_exists(\Sylius\Bundle\PaymentBundle\Checker\PaymentRequestDuplicationChecker::class, false)) {
    class_alias(PaymentRequestDuplicationChecker::class, \Sylius\Bundle\PaymentBundle\Checker\PaymentRequestDuplicationChecker::class);
}
