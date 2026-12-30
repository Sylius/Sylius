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

namespace Sylius\Component\Product\Repository;

interface_exists(\Sylius\Product\Repository\ProductAssociationTypeRepositoryInterface::class);

if (false) {
    /**
     * @deprecated since Sylius 2.4, use "\Sylius\Product\Repository\ProductAssociationTypeRepositoryInterface" instead.
     *
     * @template T of \Sylius\Product\Model\ProductAssociationTypeInterface
     *
     * @extends \Sylius\Product\Repository\ProductAssociationTypeRepositoryInterface<T>
     */
    interface ProductAssociationTypeRepositoryInterface extends \Sylius\Product\Repository\ProductAssociationTypeRepositoryInterface
    {
    }
}
