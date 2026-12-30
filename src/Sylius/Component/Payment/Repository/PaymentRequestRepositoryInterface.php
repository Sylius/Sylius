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

namespace Sylius\Component\Payment\Repository;

interface_exists(\Sylius\Payment\Repository\PaymentRequestRepositoryInterface::class);

if (false) {
    /**
     * @deprecated since Sylius 2.4, use "\Sylius\Payment\Repository\PaymentRequestRepositoryInterface" instead.
     *
     * @template T of \Sylius\Payment\Model\PaymentRequestInterface
     *
     * @extends \Sylius\Payment\Repository\PaymentRequestRepositoryInterface<T>
     */
    interface PaymentRequestRepositoryInterface extends \Sylius\Payment\Repository\PaymentRequestRepositoryInterface
    {
    }
}
