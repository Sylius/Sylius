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

namespace Sylius\Core\Symfony\OrderPay\Provider;

use Sylius\Component\Payment\Model\PaymentRequestInterface;
use Sylius\Core\Symfony\OrderPay\Processor\RouteParametersProcessorInterface;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

final class UrlProvider implements UrlProviderInterface
{
    /**
     * @param array<string, string> $routeParameters
     */
    public function __construct(
        private RouteParametersProcessorInterface $routeParametersProcessor,
        private string $route,
        private array $routeParameters,
    ) {
    }

    public function getUrl(
        PaymentRequestInterface $paymentRequest,
        int $referenceType = UrlGeneratorInterface::ABSOLUTE_PATH,
    ): string {
        $context = [
            'paymentRequest' => $paymentRequest,
            'payment' => $paymentRequest->getPayment(),
            'method' => $paymentRequest->getMethod(),
        ];

        return $this->routeParametersProcessor->process(
            $this->route,
            $this->routeParameters,
            $referenceType,
            $context,
        );
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\OrderPay\Provider\UrlProvider::class, false)) {
    class_alias(UrlProvider::class, \Sylius\Bundle\CoreBundle\OrderPay\Provider\UrlProvider::class);
}
