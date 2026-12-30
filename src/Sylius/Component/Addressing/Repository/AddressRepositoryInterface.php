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

namespace Sylius\Component\Addressing\Repository;

interface_exists(\Sylius\Addressing\Repository\AddressRepositoryInterface::class);

if (false) {
    /**
     * @deprecated since Sylius 2.4, use "\Sylius\Addressing\Repository\AddressRepositoryInterface" instead.
     *
     * @template T of \Sylius\Addressing\Model\AddressInterface
     *
     * @extends \Sylius\Addressing\Repository\AddressRepositoryInterface<T>
     */
    interface AddressRepositoryInterface extends \Sylius\Addressing\Repository\AddressRepositoryInterface
    {
    }
}
