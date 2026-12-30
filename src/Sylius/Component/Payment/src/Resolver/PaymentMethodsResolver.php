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

namespace Sylius\Payment\Resolver;

use Sylius\Payment\Model\PaymentInterface;
use Sylius\Payment\Model\PaymentMethodInterface;
use Sylius\Resource\Doctrine\Persistence\RepositoryInterface;

final class PaymentMethodsResolver implements PaymentMethodsResolverInterface
{
    /** @param RepositoryInterface<PaymentMethodInterface> $paymentMethodRepository */
    public function __construct(private RepositoryInterface $paymentMethodRepository)
    {
    }

    public function getSupportedMethods(PaymentInterface $subject): array
    {
        return $this->paymentMethodRepository->findBy(['enabled' => true]);
    }

    public function supports(PaymentInterface $subject): bool
    {
        return true;
    }
}

if (!class_exists(\Sylius\Component\Payment\Resolver\PaymentMethodsResolver::class, false)) {
    class_alias(PaymentMethodsResolver::class, \Sylius\Component\Payment\Resolver\PaymentMethodsResolver::class);
}
