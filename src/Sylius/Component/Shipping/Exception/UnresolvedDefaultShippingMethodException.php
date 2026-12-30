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

namespace Sylius\Component\Shipping\Exception;

class_exists(\Sylius\Shipping\Exception\UnresolvedDefaultShippingMethodException::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Shipping\Exception\UnresolvedDefaultShippingMethodException" instead. */
    final class UnresolvedDefaultShippingMethodException extends \Sylius\Shipping\Exception\UnresolvedDefaultShippingMethodException
    {
    }
}
