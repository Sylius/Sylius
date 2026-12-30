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

namespace Sylius\Component\Payment\Exception;

class_exists(\Sylius\Payment\Exception\UnresolvedDefaultPaymentMethodException::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Payment\Exception\UnresolvedDefaultPaymentMethodException" instead. */
    class UnresolvedDefaultPaymentMethodException extends \Sylius\Payment\Exception\UnresolvedDefaultPaymentMethodException
    {
    }
}
