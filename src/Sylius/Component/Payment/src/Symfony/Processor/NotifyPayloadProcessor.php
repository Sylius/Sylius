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

use Sylius\Payment\Model\PaymentRequestInterface;
use Sylius\Payment\Symfony\Normalizer\SymfonyRequestNormalizerInterface;
use Symfony\Component\HttpFoundation\Request;

final class NotifyPayloadProcessor implements NotifyPayloadProcessorInterface
{
    public function __construct(
        private SymfonyRequestNormalizerInterface $requestNormalizer,
    ) {
    }

    public function process(PaymentRequestInterface $paymentRequest, Request $request): void
    {
        $requestPayload = $this->requestNormalizer->normalize($request);
        $payload = $paymentRequest->getPayload();

        if (is_array($payload)) {
            $paymentRequest->setPayload(array_merge($payload, $requestPayload));
        }

        if (null === $payload) {
            $paymentRequest->setPayload($requestPayload);
        }
    }
}

if (!class_exists(\Sylius\Bundle\PaymentBundle\Processor\NotifyPayloadProcessor::class, false)) {
    class_alias(NotifyPayloadProcessor::class, \Sylius\Bundle\PaymentBundle\Processor\NotifyPayloadProcessor::class);
}
