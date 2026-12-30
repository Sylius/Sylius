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

namespace Sylius\Component\Customer\Repository;

interface_exists(\Sylius\Customer\Repository\CustomerGroupRepositoryInterface::class);

if (false) {
    /**
     * @deprecated since Sylius 2.4, use "\Sylius\Customer\Repository\CustomerGroupRepositoryInterface" instead.
     *
     * @template T of \Sylius\Customer\Model\CustomerGroupInterface
     *
     * @extends \Sylius\Customer\Repository\CustomerGroupRepositoryInterface<T>
     */
    interface CustomerGroupRepositoryInterface extends \Sylius\Customer\Repository\CustomerGroupRepositoryInterface
    {
    }
}
