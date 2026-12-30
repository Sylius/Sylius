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

namespace Sylius\Component\Shipping\Repository;

interface_exists(\Sylius\Shipping\Repository\ShippingMethodRepositoryInterface::class);

if (false) {
    /**
     * @deprecated since Sylius 2.4, use "\Sylius\Shipping\Repository\ShippingMethodRepositoryInterface" instead.
     *
     * @template T of \Sylius\Shipping\Model\ShippingMethodInterface
     *
     * @extends \Sylius\Shipping\Repository\ShippingMethodRepositoryInterface<T>
     */
    interface ShippingMethodRepositoryInterface extends \Sylius\Shipping\Repository\ShippingMethodRepositoryInterface
    {
    }
}
