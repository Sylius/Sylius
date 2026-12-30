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

interface OrderPaymentMethodSelectionAvailabilityCheckerInterface
{
    public function isPaymentMethodSelectionAvailable(OrderInterface $order): bool;
}

if (!interface_exists(\Sylius\Component\Core\Checker\OrderPaymentMethodSelectionAvailabilityCheckerInterface::class, false)) {
    class_alias(OrderPaymentMethodSelectionAvailabilityCheckerInterface::class, \Sylius\Component\Core\Checker\OrderPaymentMethodSelectionAvailabilityCheckerInterface::class);
}
