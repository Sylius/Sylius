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

namespace Sylius\Payment\Symfony\Provider;

use Sylius\Payment\Model\PaymentRequestInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

interface HttpResponseProviderInterface
{
    public function supports(
        Request $request,
        PaymentRequestInterface $paymentRequest,
    ): bool;

    public function getResponse(
        Request $request,
        PaymentRequestInterface $paymentRequest,
    ): Response;
}

if (!interface_exists(\Sylius\Bundle\PaymentBundle\Provider\HttpResponseProviderInterface::class, false)) {
    class_alias(HttpResponseProviderInterface::class, \Sylius\Bundle\PaymentBundle\Provider\HttpResponseProviderInterface::class);
}
