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
use Webmozart\Assert\Assert;

class UsernameOrEmailProvider extends AbstractUserProvider
{
    protected function findUser(string $uniqueIdentifier): ?UserInterface
    {
        if (filter_var($uniqueIdentifier, \FILTER_VALIDATE_EMAIL)) {
            return $this->userRepository->findOneByEmail($uniqueIdentifier);
        }

        $user = $this->userRepository->findOneBy(['usernameCanonical' => $uniqueIdentifier]);
        Assert::nullOrIsInstanceOf($user, UserInterface::class);

        return $user;
    }
}

if (!class_exists(\Sylius\Bundle\UserBundle\Provider\UsernameOrEmailProvider::class, false)) {
    class_alias(UsernameOrEmailProvider::class, \Sylius\Bundle\UserBundle\Provider\UsernameOrEmailProvider::class);
}
