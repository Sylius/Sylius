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

use Sylius\User\Canonicalizer\CanonicalizerInterface;
use Sylius\User\Model\UserInterface as SyliusUserInterface;
use Sylius\User\Repository\UserRepositoryInterface;
use Symfony\Component\Security\Core\Exception\UnsupportedUserException;
use Symfony\Component\Security\Core\Exception\UserNotFoundException;
use Symfony\Component\Security\Core\User\UserInterface;

abstract class AbstractUserProvider implements UserProviderInterface
{
    /**
     * @param string $supportedUserClass FQCN
     */
    public function __construct(
        protected string $supportedUserClass,
        protected UserRepositoryInterface $userRepository,
        protected CanonicalizerInterface $canonicalizer,
    ) {
    }

    public function loadUserByUsername(mixed $username): UserInterface
    {
        $username = $this->canonicalizer->canonicalize($username);
        $user = $this->findUser($username);

        if (null === $user) {
            throw new UserNotFoundException(
                sprintf('Username "%s" does not exist.', $username),
            );
        }

        return $user;
    }

    public function loadUserByIdentifier(string $identifier): UserInterface
    {
        return $this->loadUserByUsername($identifier);
    }

    public function refreshUser(UserInterface $user): UserInterface
    {
        if (!$user instanceof SyliusUserInterface) {
            throw new UnsupportedUserException(
                sprintf('User must implement "%s".', SyliusUserInterface::class),
            );
        }

        if (!$this->supportsClass($user::class)) {
            throw new UnsupportedUserException(
                sprintf('Instances of "%s" are not supported.', $user::class),
            );
        }

        /** @var UserInterface|null $reloadedUser */
        $reloadedUser = $this->userRepository->find($user->getId());
        if (null === $reloadedUser) {
            throw new UserNotFoundException(
                sprintf('User with ID "%d" could not be refreshed.', $user->getId()),
            );
        }

        return $reloadedUser;
    }

    public function supportsClass(mixed $class): bool
    {
        return $this->supportedUserClass === $class || is_subclass_of($class, $this->supportedUserClass);
    }

    abstract protected function findUser(string $uniqueIdentifier): ?UserInterface;
}

if (!class_exists(\Sylius\Bundle\UserBundle\Provider\AbstractUserProvider::class, false)) {
    class_alias(AbstractUserProvider::class, \Sylius\Bundle\UserBundle\Provider\AbstractUserProvider::class);
}
