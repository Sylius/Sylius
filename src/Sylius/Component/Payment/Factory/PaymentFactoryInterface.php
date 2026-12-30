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

namespace Sylius\Component\Payment\Factory;

interface_exists(\Sylius\Payment\Factory\PaymentFactoryInterface::class);

if (false) {
    /**
     * @deprecated since Sylius 2.4, use "\Sylius\Payment\Factory\PaymentFactoryInterface" instead.
     *
     * @template T of \Sylius\Payment\Model\PaymentInterface
     *
     * @extends \Sylius\Payment\Factory\PaymentFactoryInterface<T>
     */
    interface PaymentFactoryInterface extends \Sylius\Payment\Factory\PaymentFactoryInterface
    {
    }
}
