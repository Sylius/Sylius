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

namespace Sylius\Bundle\UserBundle\Doctrine\ORM;

class_exists(\Sylius\User\Doctrine\ORM\UserRepository::class);

if (false) {
    /**
     * @deprecated since Sylius 2.4, use "\Sylius\User\Doctrine\ORM\UserRepository" instead.
     *
     * @template T of \Sylius\User\Model\UserInterface
     *
     * @extends \Sylius\User\Doctrine\ORM\UserRepository<T>
     */
    class UserRepository extends \Sylius\User\Doctrine\ORM\UserRepository
    {
    }
}
