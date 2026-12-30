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

use Sylius\Payment\Exception\UnresolvedDefaultPaymentMethodException;
use Sylius\Payment\Model\PaymentInterface;
use Sylius\Payment\Model\PaymentMethodInterface;
use Sylius\Payment\Repository\PaymentMethodRepositoryInterface;
use Webmozart\Assert\Assert;

final class DefaultPaymentMethodResolver implements DefaultPaymentMethodResolverInterface
{
    public function __construct(private PaymentMethodRepositoryInterface $paymentMethodRepository)
    {
    }

    /**
     * @throws UnresolvedDefaultPaymentMethodException
     */
    public function getDefaultPaymentMethod(PaymentInterface $payment): PaymentMethodInterface
    {
        $paymentMethods = $this->paymentMethodRepository->findBy(['enabled' => true]);
        if (empty($paymentMethods)) {
            throw new UnresolvedDefaultPaymentMethodException();
        }
        $paymentMethod = $paymentMethods[0];
        Assert::isInstanceOf($paymentMethod, PaymentMethodInterface::class);

        return $paymentMethod;
    }
}

if (!class_exists(\Sylius\Component\Payment\Resolver\DefaultPaymentMethodResolver::class, false)) {
    class_alias(DefaultPaymentMethodResolver::class, \Sylius\Component\Payment\Resolver\DefaultPaymentMethodResolver::class);
}
