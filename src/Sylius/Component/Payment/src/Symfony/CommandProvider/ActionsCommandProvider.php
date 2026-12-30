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

namespace Sylius\Payment\Symfony\CommandProvider;

use Sylius\Payment\CommandProvider\PaymentRequestCommandProviderInterface;
use Sylius\Payment\Model\PaymentRequestInterface;
use Symfony\Contracts\Service\ServiceProviderInterface;

final class ActionsCommandProvider extends AbstractServiceCommandProvider
{
    /** @param ServiceProviderInterface<PaymentRequestCommandProviderInterface> $locator */
    public function __construct(protected ServiceProviderInterface $locator)
    {
    }

    protected function getCommandProviderIndex(PaymentRequestInterface $paymentRequest): string
    {
        return $paymentRequest->getAction();
    }
}

if (!class_exists(\Sylius\Bundle\PaymentBundle\CommandProvider\ActionsCommandProvider::class, false)) {
    class_alias(ActionsCommandProvider::class, \Sylius\Bundle\PaymentBundle\CommandProvider\ActionsCommandProvider::class);
}
