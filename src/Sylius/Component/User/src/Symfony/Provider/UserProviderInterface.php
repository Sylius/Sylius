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

namespace Sylius\User\Symfony\Provider;

use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\User\UserProviderInterface as BaseUserProviderInterface;

interface UserProviderInterface extends BaseUserProviderInterface
{
    public function loadUserByUsername(mixed $username): UserInterface;
}

if (!interface_exists(\Sylius\Bundle\UserBundle\Provider\UserProviderInterface::class, false)) {
    class_alias(UserProviderInterface::class, \Sylius\Bundle\UserBundle\Provider\UserProviderInterface::class);
}
