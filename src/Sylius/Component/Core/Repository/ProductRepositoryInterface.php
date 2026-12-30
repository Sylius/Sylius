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

interface_exists(\Sylius\Core\Repository\ProductRepositoryInterface::class);

if (false) {
    /**
     * @deprecated since Sylius 2.4, use "\Sylius\Core\Repository\ProductRepositoryInterface" instead.
     *
     * @template T of \Sylius\Core\Model\ProductInterface
     *
     * @extends \Sylius\Core\Repository\ProductRepositoryInterface<T>
     */
    interface ProductRepositoryInterface extends \Sylius\Core\Repository\ProductRepositoryInterface
    {
    }
}
