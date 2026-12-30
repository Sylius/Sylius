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

namespace Sylius\User\Reloader;

use Sylius\User\Model\UserInterface;

interface UserReloaderInterface
{
    public function reloadUser(UserInterface $user): void;
}

if (!interface_exists(\Sylius\Bundle\UserBundle\Reloader\UserReloaderInterface::class, false)) {
    class_alias(UserReloaderInterface::class, \Sylius\Bundle\UserBundle\Reloader\UserReloaderInterface::class);
}
