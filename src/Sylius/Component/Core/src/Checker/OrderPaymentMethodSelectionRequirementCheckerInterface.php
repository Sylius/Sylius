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

interface OrderPaymentMethodSelectionRequirementCheckerInterface
{
    public function isPaymentMethodSelectionRequired(OrderInterface $order): bool;
}

if (!interface_exists(\Sylius\Component\Core\Checker\OrderPaymentMethodSelectionRequirementCheckerInterface::class, false)) {
    class_alias(OrderPaymentMethodSelectionRequirementCheckerInterface::class, \Sylius\Component\Core\Checker\OrderPaymentMethodSelectionRequirementCheckerInterface::class);
}
