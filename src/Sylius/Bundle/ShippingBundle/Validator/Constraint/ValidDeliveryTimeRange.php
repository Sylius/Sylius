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

namespace Sylius\Bundle\ShippingBundle\Validator\Constraint;

class_exists(\Sylius\Shipping\Symfony\Validator\Constraint\ValidDeliveryTimeRange::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Shipping\Symfony\Validator\Constraint\ValidDeliveryTimeRange" instead. */
    final class ValidDeliveryTimeRange extends \Sylius\Shipping\Symfony\Validator\Constraint\ValidDeliveryTimeRange
    {
    }
}
