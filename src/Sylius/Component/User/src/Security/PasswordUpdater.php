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

namespace Sylius\User\Security;

use Sylius\User\Model\CredentialsHolderInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

final readonly class PasswordUpdater implements PasswordUpdaterInterface
{
    public function __construct(private UserPasswordHasherInterface $userPasswordHasher)
    {
    }

    public function updatePassword(CredentialsHolderInterface $user): void
    {
        if (in_array($user->getPlainPassword(), ['', null], true)) {
            return;
        }

        $user->setPassword($this->userPasswordHasher->hashPassword($user, $user->getPlainPassword()));
        $user->eraseCredentials();
    }
}

if (!class_exists(\Sylius\Component\User\Security\PasswordUpdater::class, false)) {
    class_alias(PasswordUpdater::class, \Sylius\Component\User\Security\PasswordUpdater::class);
}
