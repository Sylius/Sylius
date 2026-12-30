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

namespace Sylius\Core\Security;

interface UserPasswordResetterInterface
{
    public function reset(string $token, string $password): void;
}

if (!interface_exists(\Sylius\Bundle\CoreBundle\Security\UserPasswordResetterInterface::class, false)) {
    class_alias(UserPasswordResetterInterface::class, \Sylius\Bundle\CoreBundle\Security\UserPasswordResetterInterface::class);
}
