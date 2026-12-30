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

use Sylius\Abstraction\StateMachine\StateMachineInterface;
use Sylius\Payment\Model\PaymentRequestInterface;
use Sylius\Payment\PaymentRequestTransitions;

final class FinalizedPaymentRequestChecker implements FinalizedPaymentRequestCheckerInterface
{
    public function __construct(private StateMachineInterface $stateMachine)
    {
    }

    public function isFinal(PaymentRequestInterface $paymentRequest): bool
    {
        return null === $this->stateMachine->getTransitionFromState(
            $paymentRequest,
            PaymentRequestTransitions::GRAPH,
            $paymentRequest->getState(),
        );
    }
}

if (!class_exists(\Sylius\Bundle\PaymentBundle\Checker\FinalizedPaymentRequestChecker::class, false)) {
    class_alias(FinalizedPaymentRequestChecker::class, \Sylius\Bundle\PaymentBundle\Checker\FinalizedPaymentRequestChecker::class);
}
