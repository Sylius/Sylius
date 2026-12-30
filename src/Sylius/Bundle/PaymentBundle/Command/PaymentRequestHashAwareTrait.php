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

namespace Sylius\Bundle\PaymentBundle\Command;

trait_exists(\Sylius\Payment\Command\PaymentRequestHashAwareTrait::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Payment\Command\PaymentRequestHashAwareTrait" instead. */
    trait PaymentRequestHashAwareTrait
    {
        use \Sylius\Payment\Command\PaymentRequestHashAwareTrait;
    }
}
