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

namespace Sylius\Core\Checker;

use Sylius\Component\Payment\Resolver\PaymentMethodsResolverInterface;
use Sylius\Core\Model\OrderInterface;

final class OrderPaymentMethodSelectionRequirementChecker implements OrderPaymentMethodSelectionRequirementCheckerInterface
{
    public function __construct(private PaymentMethodsResolverInterface $paymentMethodsResolver)
    {
    }

    public function isPaymentMethodSelectionRequired(OrderInterface $order): bool
    {
        if ($order->getTotal() <= 0) {
            return false;
        }

        if (!$order->getChannel()->isSkippingPaymentStepAllowed() || $order->getPayments()->isEmpty()) {
            return true;
        }

        foreach ($order->getPayments() as $payment) {
            $supportedMethods = $this->paymentMethodsResolver->getSupportedMethods($payment);

            if (count($supportedMethods) !== 1) {
                return true;
            }

            $currentMethod = $payment->getMethod();
            if (null !== $currentMethod && !in_array($currentMethod, $supportedMethods, true)) {
                return true;
            }
        }

        return false;
    }
}

if (!class_exists(\Sylius\Component\Core\Checker\OrderPaymentMethodSelectionRequirementChecker::class, false)) {
    class_alias(OrderPaymentMethodSelectionRequirementChecker::class, \Sylius\Component\Core\Checker\OrderPaymentMethodSelectionRequirementChecker::class);
}
