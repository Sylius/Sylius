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
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

interface HttpResponseProcessorInterface
{
    public function process(
        Request $request,
        PaymentRequestInterface $paymentRequest,
    ): ?Response;
}

if (!interface_exists(\Sylius\Bundle\PaymentBundle\Processor\HttpResponseProcessorInterface::class, false)) {
    class_alias(HttpResponseProcessorInterface::class, \Sylius\Bundle\PaymentBundle\Processor\HttpResponseProcessorInterface::class);
}
