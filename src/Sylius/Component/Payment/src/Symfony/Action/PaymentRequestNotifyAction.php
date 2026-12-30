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

namespace Sylius\Payment\Symfony\Action;

use Doctrine\ORM\EntityManagerInterface;
use Sylius\Payment\Announcer\PaymentRequestAnnouncerInterface;
use Sylius\Payment\Checker\FinalizedPaymentRequestCheckerInterface;
use Sylius\Payment\Model\PaymentRequestInterface;
use Sylius\Payment\Repository\PaymentRequestRepositoryInterface;
use Sylius\Payment\Symfony\Processor\NotifyPayloadProcessorInterface;
use Sylius\Payment\Symfony\Provider\NotifyResponseProviderInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

final class PaymentRequestNotifyAction
{
    /**
     * @param PaymentRequestRepositoryInterface<PaymentRequestInterface> $paymentRequestRepository
     */
    public function __construct(
        private PaymentRequestRepositoryInterface $paymentRequestRepository,
        private FinalizedPaymentRequestCheckerInterface $finalizedPaymentRequestChecker,
        private NotifyPayloadProcessorInterface $notifyPayloadProcessor,
        private EntityManagerInterface $paymentRequestManager,
        private PaymentRequestAnnouncerInterface $paymentRequestAnnouncer,
        private NotifyResponseProviderInterface $notifyResponseProvider,
    ) {
    }

    public function __invoke(Request $request, string $hash): Response
    {
        $paymentRequest = $this->paymentRequestRepository->find($hash);

        if (null === $paymentRequest) {
            throw new NotFoundHttpException(sprintf('No payment request found with hash "%s".', $hash));
        }

        if ($this->finalizedPaymentRequestChecker->isFinal($paymentRequest)) {
            throw new NotFoundHttpException(sprintf('The payment request with hash "%s" is on a final state (state: %s).', $hash, $paymentRequest->getState()));
        }

        $this->notifyPayloadProcessor->process($paymentRequest, $request);

        $this->paymentRequestManager->flush();

        $this->paymentRequestAnnouncer->dispatchPaymentRequestCommand($paymentRequest);

        return $this->notifyResponseProvider->provide($paymentRequest);
    }
}

if (!class_exists(\Sylius\Bundle\PaymentBundle\Action\PaymentRequestNotifyAction::class, false)) {
    class_alias(PaymentRequestNotifyAction::class, \Sylius\Bundle\PaymentBundle\Action\PaymentRequestNotifyAction::class);
}
