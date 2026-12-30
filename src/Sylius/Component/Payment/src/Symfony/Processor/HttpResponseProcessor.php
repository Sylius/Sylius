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

namespace Sylius\Payment\Symfony\Processor;

use Sylius\Payment\Announcer\PaymentRequestAnnouncerInterface;
use Sylius\Payment\Model\PaymentRequestInterface;
use Sylius\Payment\Symfony\Provider\ServiceProviderAwareProviderInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

final class HttpResponseProcessor implements HttpResponseProcessorInterface
{
    public function __construct(
        private PaymentRequestAnnouncerInterface $paymentRequestAnnouncer,
        private ServiceProviderAwareProviderInterface $httpResponseProvider,
    ) {
    }

    public function process(
        Request $request,
        PaymentRequestInterface $paymentRequest,
    ): ?Response {
        $this->paymentRequestAnnouncer->dispatchPaymentRequestCommand($paymentRequest);

        if ($this->httpResponseProvider->supports($request, $paymentRequest)) {
            return $this->httpResponseProvider->getResponse($request, $paymentRequest);
        }

        return null;
    }
}

if (!class_exists(\Sylius\Bundle\PaymentBundle\Processor\HttpResponseProcessor::class, false)) {
    class_alias(HttpResponseProcessor::class, \Sylius\Bundle\PaymentBundle\Processor\HttpResponseProcessor::class);
}
