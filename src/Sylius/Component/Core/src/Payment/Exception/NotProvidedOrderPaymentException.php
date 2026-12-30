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

namespace Sylius\Core\Payment\Exception;

final class NotProvidedOrderPaymentException extends \Exception
{
    public function __construct()
    {
        parent::__construct('Order payment could not be provided!');
    }
}

if (!class_exists(\Sylius\Component\Core\Payment\Exception\NotProvidedOrderPaymentException::class, false)) {
    class_alias(NotProvidedOrderPaymentException::class, \Sylius\Component\Core\Payment\Exception\NotProvidedOrderPaymentException::class);
}
