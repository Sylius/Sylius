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

namespace Sylius\Component\Core\Factory;

interface_exists(\Sylius\Core\Factory\AddressFactoryInterface::class);

if (false) {
    /**
     * @deprecated since Sylius 2.4, use "\Sylius\Core\Factory\AddressFactoryInterface" instead.
     *
     * @template T of \Sylius\Core\Model\AddressInterface
     *
     * @extends \Sylius\Core\Factory\AddressFactoryInterface<T>
     */
    interface AddressFactoryInterface extends \Sylius\Core\Factory\AddressFactoryInterface
    {
    }
}
