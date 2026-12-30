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

namespace Sylius\Component\Payment\Resolver;

class_exists(\Sylius\Payment\Resolver\DefaultPaymentMethodResolver::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Payment\Resolver\DefaultPaymentMethodResolver" instead. */
    final class DefaultPaymentMethodResolver extends \Sylius\Payment\Resolver\DefaultPaymentMethodResolver
    {
    }
}
