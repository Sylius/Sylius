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

use Sylius\Core\Model\OrderInterface;

final class OrderPaymentMethodSelectionAvailabilityChecker implements OrderPaymentMethodSelectionAvailabilityCheckerInterface
{
    public function isPaymentMethodSelectionAvailable(OrderInterface $order): bool
    {
        return $order->getTotal() > 0;
    }
}

if (!class_exists(\Sylius\Component\Core\Checker\OrderPaymentMethodSelectionAvailabilityChecker::class, false)) {
    class_alias(OrderPaymentMethodSelectionAvailabilityChecker::class, \Sylius\Component\Core\Checker\OrderPaymentMethodSelectionAvailabilityChecker::class);
}
