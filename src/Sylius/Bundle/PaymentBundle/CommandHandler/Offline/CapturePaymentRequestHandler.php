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

namespace Sylius\Bundle\PaymentBundle\CommandHandler\Offline;

class_exists(\Sylius\Payment\Symfony\CommandHandler\Offline\CapturePaymentRequestHandler::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Payment\Symfony\CommandHandler\Offline\CapturePaymentRequestHandler" instead. */
    final readonly class CapturePaymentRequestHandler extends \Sylius\Payment\Symfony\CommandHandler\Offline\CapturePaymentRequestHandler
    {
    }
}
