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

namespace Sylius\Component\Order\Repository;

interface_exists(\Sylius\Order\Repository\OrderRepositoryInterface::class);

if (false) {
    /**
     * @deprecated since Sylius 2.4, use "\Sylius\Order\Repository\OrderRepositoryInterface" instead.
     *
     * @template T of \Sylius\Order\Model\OrderInterface
     *
     * @extends \Sylius\Order\Repository\OrderRepositoryInterface<T>
     */
    interface OrderRepositoryInterface extends \Sylius\Order\Repository\OrderRepositoryInterface
    {
    }
}
