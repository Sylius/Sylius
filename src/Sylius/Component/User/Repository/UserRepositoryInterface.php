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

namespace Sylius\Component\User\Repository;

interface_exists(\Sylius\User\Repository\UserRepositoryInterface::class);

if (false) {
    /**
     * @deprecated since Sylius 2.4, use "\Sylius\User\Repository\UserRepositoryInterface" instead.
     *
     * @template T of \Sylius\User\Model\UserInterface
     *
     * @extends \Sylius\User\Repository\UserRepositoryInterface<T>
     */
    interface UserRepositoryInterface extends \Sylius\User\Repository\UserRepositoryInterface
    {
    }
}
