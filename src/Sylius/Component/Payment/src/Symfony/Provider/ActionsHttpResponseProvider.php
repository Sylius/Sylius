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
use Symfony\Contracts\Service\ServiceProviderInterface;

final class ActionsHttpResponseProvider extends AbstractServiceProvider
{
    /** @param ServiceProviderInterface<HttpResponseProviderInterface> $locator */
    public function __construct(protected ServiceProviderInterface $locator)
    {
    }

    protected function getHttpResponseProviderIndex(PaymentRequestInterface $paymentRequest): string
    {
        return $paymentRequest->getAction();
    }
}

if (!class_exists(\Sylius\Bundle\PaymentBundle\Provider\ActionsHttpResponseProvider::class, false)) {
    class_alias(ActionsHttpResponseProvider::class, \Sylius\Bundle\PaymentBundle\Provider\ActionsHttpResponseProvider::class);
}
