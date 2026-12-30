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

namespace Sylius\Core\StateResolver;

use Sylius\Abstraction\StateMachine\StateMachineInterface;
use Sylius\Component\Order\Model\OrderInterface as BaseOrderInterface;
use Sylius\Component\Order\StateResolver\StateResolverInterface;
use Sylius\Core\Checker\OrderPaymentMethodSelectionRequirementCheckerInterface;
use Sylius\Core\Checker\OrderShippingMethodSelectionRequirementCheckerInterface;
use Sylius\Core\Model\OrderInterface;
use Sylius\Core\OrderCheckoutTransitions;
use Webmozart\Assert\Assert;

final class CheckoutStateResolver implements StateResolverInterface
{
    public function __construct(
        private StateMachineInterface $stateMachine,
        private OrderPaymentMethodSelectionRequirementCheckerInterface $orderPaymentMethodSelectionRequirementChecker,
        private OrderShippingMethodSelectionRequirementCheckerInterface $orderShippingMethodSelectionRequirementChecker,
    ) {
    }

    public function resolve(BaseOrderInterface $order): void
    {
        Assert::isInstanceOf($order, OrderInterface::class);

        if (
            !$this->orderShippingMethodSelectionRequirementChecker->isShippingMethodSelectionRequired($order) &&
            $this->stateMachine->can($order, OrderCheckoutTransitions::GRAPH, OrderCheckoutTransitions::TRANSITION_SKIP_SHIPPING)
        ) {
            $this->stateMachine->apply($order, OrderCheckoutTransitions::GRAPH, OrderCheckoutTransitions::TRANSITION_SKIP_SHIPPING);
        }

        if (
            !$this->orderPaymentMethodSelectionRequirementChecker->isPaymentMethodSelectionRequired($order) &&
            $this->stateMachine->can($order, OrderCheckoutTransitions::GRAPH, OrderCheckoutTransitions::TRANSITION_SKIP_PAYMENT)
        ) {
            $this->stateMachine->apply($order, OrderCheckoutTransitions::GRAPH, OrderCheckoutTransitions::TRANSITION_SKIP_PAYMENT);
        }
    }
}

if (!class_exists(\Sylius\Component\Core\StateResolver\CheckoutStateResolver::class, false)) {
    class_alias(CheckoutStateResolver::class, \Sylius\Component\Core\StateResolver\CheckoutStateResolver::class);
}
