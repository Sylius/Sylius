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

use Sylius\Payment\Announcer\PaymentRequestAnnouncerInterface;
use Sylius\Payment\Factory\PaymentRequestFactoryInterface;
use Sylius\Payment\Model\PaymentMethodInterface;
use Sylius\Payment\Model\PaymentRequestInterface;
use Sylius\Payment\Repository\PaymentMethodRepositoryInterface;
use Sylius\Payment\Repository\PaymentRequestRepositoryInterface;
use Sylius\Payment\Symfony\Processor\NotifyPayloadProcessorInterface;
use Sylius\Payment\Symfony\Provider\NotifyPaymentProviderInterface;
use Sylius\Payment\Symfony\Provider\NotifyResponseProviderInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

final class PaymentMethodNotifyAction
{
    /**
     * @param PaymentMethodRepositoryInterface<PaymentMethodInterface> $paymentMethodRepository
     * @param PaymentRequestFactoryInterface<PaymentRequestInterface> $paymentRequestFactory
     * @param PaymentRequestRepositoryInterface<PaymentRequestInterface> $paymentRequestRepository
     */
    public function __construct(
        private PaymentMethodRepositoryInterface $paymentMethodRepository,
        private NotifyPaymentProviderInterface $notifyPaymentProvider,
        private PaymentRequestFactoryInterface $paymentRequestFactory,
        private NotifyPayloadProcessorInterface $notifyPayloadProcessor,
        private PaymentRequestRepositoryInterface $paymentRequestRepository,
        private PaymentRequestAnnouncerInterface $paymentRequestAnnouncer,
        private NotifyResponseProviderInterface $notifyResponseProvider,
    ) {
    }

    public function __invoke(Request $request, string $code): Response
    {
        $paymentMethod = $this->paymentMethodRepository->findOneBy([
            'code' => $code,
        ]);

        if (null === $paymentMethod) {
            throw new NotFoundHttpException(sprintf('No payment method found with code "%s".', $code));
        }

        $payment = $this->notifyPaymentProvider->getPayment($request, $paymentMethod);

        $paymentRequest = $this->paymentRequestFactory->create($payment, $paymentMethod);
        $paymentRequest->setAction(PaymentRequestInterface::ACTION_NOTIFY);

        $this->notifyPayloadProcessor->process($paymentRequest, $request);

        $this->paymentRequestRepository->add($paymentRequest);

        $this->paymentRequestAnnouncer->dispatchPaymentRequestCommand($paymentRequest);

        return $this->notifyResponseProvider->provide($paymentRequest);
    }
}

if (!class_exists(\Sylius\Bundle\PaymentBundle\Action\PaymentMethodNotifyAction::class, false)) {
    class_alias(PaymentMethodNotifyAction::class, \Sylius\Bundle\PaymentBundle\Action\PaymentMethodNotifyAction::class);
}
