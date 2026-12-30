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

namespace Sylius\Payment\Command\Offline;

use Sylius\Payment\Command\PaymentRequestHashAwareInterface;
use Sylius\Payment\Command\PaymentRequestHashAwareTrait;

class CapturePaymentRequest implements PaymentRequestHashAwareInterface
{
    use PaymentRequestHashAwareTrait;

    public function __construct(protected ?string $hash)
    {
    }
}

if (!class_exists(\Sylius\Bundle\PaymentBundle\Command\Offline\CapturePaymentRequest::class, false)) {
    class_alias(CapturePaymentRequest::class, \Sylius\Bundle\PaymentBundle\Command\Offline\CapturePaymentRequest::class);
}
