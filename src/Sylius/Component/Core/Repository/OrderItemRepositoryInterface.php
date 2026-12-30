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

namespace Sylius\Component\Core\Repository;

interface_exists(\Sylius\Core\Repository\OrderItemRepositoryInterface::class);

if (false) {
    /**
     * @deprecated since Sylius 2.4, use "\Sylius\Core\Repository\OrderItemRepositoryInterface" instead.
     *
     * @template T of \Sylius\Core\Model\OrderItemInterface
     *
     * @extends \Sylius\Core\Repository\OrderItemRepositoryInterface<T>
     */
    interface OrderItemRepositoryInterface extends \Sylius\Core\Repository\OrderItemRepositoryInterface
    {
    }
}
