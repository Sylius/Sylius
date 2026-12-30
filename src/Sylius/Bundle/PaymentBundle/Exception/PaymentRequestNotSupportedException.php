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

namespace Sylius\Bundle\PaymentBundle\Exception;

class_exists(\Sylius\Payment\Exception\PaymentRequestNotSupportedException::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Payment\Exception\PaymentRequestNotSupportedException" instead. */
    final class PaymentRequestNotSupportedException extends \Sylius\Payment\Exception\PaymentRequestNotSupportedException
    {
    }
}
