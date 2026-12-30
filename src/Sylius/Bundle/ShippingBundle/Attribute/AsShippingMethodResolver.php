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

namespace Sylius\Bundle\ShippingBundle\Attribute;

class_exists(\Sylius\Shipping\Attribute\AsShippingMethodResolver::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Shipping\Attribute\AsShippingMethodResolver" instead. */
    final class AsShippingMethodResolver extends \Sylius\Shipping\Attribute\AsShippingMethodResolver
    {
    }
}
