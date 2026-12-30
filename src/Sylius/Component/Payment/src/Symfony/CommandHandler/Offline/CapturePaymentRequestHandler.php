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

namespace Sylius\Payment\Symfony\CommandHandler\Offline;

use Sylius\Abstraction\StateMachine\StateMachineInterface;
use Sylius\Payment\Command\Offline\CapturePaymentRequest;
use Sylius\Payment\PaymentRequestTransitions;
use Sylius\Payment\Provider\PaymentRequestProviderInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class CapturePaymentRequestHandler
{
    public function __construct(
        private PaymentRequestProviderInterface $paymentRequestProvider,
        private StateMachineInterface $stateMachine,
    ) {
    }

    public function __invoke(CapturePaymentRequest $capturePaymentRequest): void
    {
        $paymentRequest = $this->paymentRequestProvider->provide($capturePaymentRequest);

        $this->stateMachine->apply(
            $paymentRequest,
            PaymentRequestTransitions::GRAPH,
            PaymentRequestTransitions::TRANSITION_COMPLETE,
        );
    }
}

if (!class_exists(\Sylius\Bundle\PaymentBundle\CommandHandler\Offline\CapturePaymentRequestHandler::class, false)) {
    class_alias(CapturePaymentRequestHandler::class, \Sylius\Bundle\PaymentBundle\CommandHandler\Offline\CapturePaymentRequestHandler::class);
}
