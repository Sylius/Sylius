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

namespace Sylius\User\Security\Checker;

use Sylius\Resource\Doctrine\Persistence\RepositoryInterface;
use Sylius\User\Model\UserInterface;

final class TokenUniquenessChecker implements UniquenessCheckerInterface
{
    /** @param RepositoryInterface<UserInterface> $repository */
    public function __construct(
        private RepositoryInterface $repository,
        private string $tokenFieldName,
    ) {
    }

    public function isUnique(string $token): bool
    {
        return null === $this->repository->findOneBy([$this->tokenFieldName => $token]);
    }
}

if (!class_exists(\Sylius\Component\User\Security\Checker\TokenUniquenessChecker::class, false)) {
    class_alias(TokenUniquenessChecker::class, \Sylius\Component\User\Security\Checker\TokenUniquenessChecker::class);
}
