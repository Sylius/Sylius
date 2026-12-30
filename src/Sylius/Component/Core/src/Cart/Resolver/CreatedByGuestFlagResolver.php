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

namespace Sylius\Core\Cart\Resolver;

use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\Security\Core\User\UserInterface;

final class CreatedByGuestFlagResolver implements CreatedByGuestFlagResolverInterface
{
    private TokenStorageInterface $tokenStorage;

    public function __construct(TokenStorageInterface $tokenStorage)
    {
        $this->tokenStorage = $tokenStorage;
    }

    public function resolveFlag(): bool
    {
        $token = $this->tokenStorage->getToken();
        if ($token === null) {
            return true;
        }

        /** @var UserInterface|null $user */
        $user = $token->getUser();

        return null === $user;
    }
}

if (!class_exists(\Sylius\Component\Core\Cart\Resolver\CreatedByGuestFlagResolver::class, false)) {
    class_alias(CreatedByGuestFlagResolver::class, \Sylius\Component\Core\Cart\Resolver\CreatedByGuestFlagResolver::class);
}
