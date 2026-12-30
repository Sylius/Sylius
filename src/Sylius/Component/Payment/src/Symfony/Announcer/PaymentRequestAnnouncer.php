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

namespace Sylius\Payment\Symfony\Announcer;

use Sylius\Payment\Announcer\PaymentRequestAnnouncerInterface;
use Sylius\Payment\Checker\FinalizedPaymentRequestCheckerInterface;
use Sylius\Payment\CommandProvider\PaymentRequestCommandProviderInterface;
use Sylius\Payment\Model\PaymentRequestInterface;
use Symfony\Component\Messenger\MessageBusInterface;

final readonly class PaymentRequestAnnouncer implements PaymentRequestAnnouncerInterface
{
    public function __construct(
        private FinalizedPaymentRequestCheckerInterface $finalizedPaymentRequestChecker,
        private PaymentRequestCommandProviderInterface $paymentRequestCommandProvider,
        private MessageBusInterface $commandBus,
    ) {
    }

    public function dispatchPaymentRequestCommand(PaymentRequestInterface $paymentRequest): void
    {
        if ($this->finalizedPaymentRequestChecker->isFinal($paymentRequest)) {
            return;
        }

        $this->commandBus->dispatch($this->paymentRequestCommandProvider->provide($paymentRequest));
    }
}

if (!class_exists(\Sylius\Bundle\PaymentBundle\Announcer\PaymentRequestAnnouncer::class, false)) {
    class_alias(PaymentRequestAnnouncer::class, \Sylius\Bundle\PaymentBundle\Announcer\PaymentRequestAnnouncer::class);
}
