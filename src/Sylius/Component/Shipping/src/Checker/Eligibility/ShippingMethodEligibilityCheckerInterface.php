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

namespace Sylius\Shipping\Checker\Eligibility;

use Sylius\Shipping\Model\ShippingMethodInterface;
use Sylius\Shipping\Model\ShippingSubjectInterface;

interface ShippingMethodEligibilityCheckerInterface
{
    public function isEligible(ShippingSubjectInterface $shippingSubject, ShippingMethodInterface $shippingMethod): bool;
}

if (!interface_exists(\Sylius\Component\Shipping\Checker\Eligibility\ShippingMethodEligibilityCheckerInterface::class, false)) {
    class_alias(ShippingMethodEligibilityCheckerInterface::class, \Sylius\Component\Shipping\Checker\Eligibility\ShippingMethodEligibilityCheckerInterface::class);
}
