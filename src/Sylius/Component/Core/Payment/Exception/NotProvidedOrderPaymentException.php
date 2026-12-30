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

namespace Sylius\Component\Core\Payment\Exception;

class_exists(\Sylius\Core\Payment\Exception\NotProvidedOrderPaymentException::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Core\Payment\Exception\NotProvidedOrderPaymentException" instead. */
    final class NotProvidedOrderPaymentException extends \Sylius\Core\Payment\Exception\NotProvidedOrderPaymentException
    {
    }
}
