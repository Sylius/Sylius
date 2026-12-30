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

namespace Sylius\Component\Order\Factory;

interface_exists(\Sylius\Order\Factory\OrderItemUnitFactoryInterface::class);

if (false) {
    /**
     * @deprecated since Sylius 2.4, use "\Sylius\Order\Factory\OrderItemUnitFactoryInterface" instead.
     *
     * @template T of \Sylius\Order\Model\OrderItemUnitInterface
     *
     * @extends \Sylius\Order\Factory\OrderItemUnitFactoryInterface<T>
     */
    interface OrderItemUnitFactoryInterface extends \Sylius\Order\Factory\OrderItemUnitFactoryInterface
    {
    }
}
