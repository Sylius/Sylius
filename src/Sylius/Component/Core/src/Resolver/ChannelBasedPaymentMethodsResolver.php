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

namespace Sylius\Core\Resolver;

use Sylius\Component\Payment\Model\PaymentInterface as BasePaymentInterface;
use Sylius\Component\Payment\Resolver\PaymentMethodsResolverInterface;
use Sylius\Core\Model\PaymentInterface;
use Sylius\Core\Repository\PaymentMethodRepositoryInterface;
use Webmozart\Assert\Assert;

final class ChannelBasedPaymentMethodsResolver implements PaymentMethodsResolverInterface
{
    public function __construct(private PaymentMethodRepositoryInterface $paymentMethodRepository)
    {
    }

    public function getSupportedMethods(BasePaymentInterface $subject): array
    {
        /** @var PaymentInterface $subject */
        Assert::isInstanceOf($subject, PaymentInterface::class);
        Assert::true($this->supports($subject), 'This payment method is not support by resolver');

        return $this->paymentMethodRepository->findEnabledForChannel($subject->getOrder()->getChannel());
    }

    public function supports(BasePaymentInterface $subject): bool
    {
        return $subject instanceof PaymentInterface &&
            null !== $subject->getOrder() &&
            null !== $subject->getOrder()->getChannel()
        ;
    }
}

if (!class_exists(\Sylius\Component\Core\Resolver\ChannelBasedPaymentMethodsResolver::class, false)) {
    class_alias(ChannelBasedPaymentMethodsResolver::class, \Sylius\Component\Core\Resolver\ChannelBasedPaymentMethodsResolver::class);
}
