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

namespace Sylius\Component\Core\Payment\Provider;

interface_exists(\Sylius\Core\Payment\Provider\OrderPaymentProviderInterface::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Core\Payment\Provider\OrderPaymentProviderInterface" instead. */
    interface OrderPaymentProviderInterface extends \Sylius\Core\Payment\Provider\OrderPaymentProviderInterface
    {
    }
}
