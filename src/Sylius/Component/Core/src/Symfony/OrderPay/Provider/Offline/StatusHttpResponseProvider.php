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

namespace Sylius\Core\Symfony\OrderPay\Provider\Offline;

use Sylius\Bundle\PaymentBundle\Provider\HttpResponseProviderInterface;
use Sylius\Component\Payment\Model\PaymentRequestInterface;
use Sylius\Core\Symfony\OrderPay\Provider\FinalUrlProviderInterface;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

final class StatusHttpResponseProvider implements HttpResponseProviderInterface
{
    public function __construct(private FinalUrlProviderInterface $finalUrlProvider)
    {
    }

    public function supports(
        Request $request,
        PaymentRequestInterface $paymentRequest,
    ): bool {
        return $paymentRequest->getAction() === PaymentRequestInterface::ACTION_STATUS;
    }

    public function getResponse(
        Request $request,
        PaymentRequestInterface $paymentRequest,
    ): Response {
        // Force null payment to go to the thank you page
        return new RedirectResponse($this->finalUrlProvider->getUrl(null));
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\OrderPay\Provider\Offline\StatusHttpResponseProvider::class, false)) {
    class_alias(StatusHttpResponseProvider::class, \Sylius\Bundle\CoreBundle\OrderPay\Provider\Offline\StatusHttpResponseProvider::class);
}
