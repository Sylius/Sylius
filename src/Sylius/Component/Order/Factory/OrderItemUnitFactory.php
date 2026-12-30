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

class_exists(\Sylius\Order\Factory\OrderItemUnitFactory::class);

if (false) {
    /**
     * @deprecated since Sylius 2.4, use "\Sylius\Order\Factory\OrderItemUnitFactory" instead.
     *
     * @template T of \Sylius\Order\Model\OrderItemUnitInterface
     *
     * @extends \Sylius\Order\Factory\OrderItemUnitFactory<T>
     */
    class OrderItemUnitFactory extends \Sylius\Order\Factory\OrderItemUnitFactory
    {
    }
}
