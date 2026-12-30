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

class EmailProvider extends AbstractUserProvider
{
    protected function findUser(string $uniqueIdentifier): ?UserInterface
    {
        return $this->userRepository->findOneByEmail($uniqueIdentifier);
    }
}

if (!class_exists(\Sylius\Bundle\UserBundle\Provider\EmailProvider::class, false)) {
    class_alias(EmailProvider::class, \Sylius\Bundle\UserBundle\Provider\EmailProvider::class);
}
