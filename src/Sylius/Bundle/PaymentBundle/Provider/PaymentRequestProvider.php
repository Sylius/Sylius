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

namespace Sylius\Bundle\PaymentBundle\Provider;

class_exists(\Sylius\Payment\Provider\PaymentRequestProvider::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Payment\Provider\PaymentRequestProvider" instead. */
    final class PaymentRequestProvider extends \Sylius\Payment\Provider\PaymentRequestProvider
    {
    }
}
