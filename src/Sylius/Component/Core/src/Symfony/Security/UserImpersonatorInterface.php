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

namespace Sylius\Core\Symfony\Security;

use Symfony\Component\Security\Core\User\UserInterface;

interface UserImpersonatorInterface
{
    public function impersonate(UserInterface $user): void;
}

if (!interface_exists(\Sylius\Bundle\CoreBundle\Security\UserImpersonatorInterface::class, false)) {
    class_alias(UserImpersonatorInterface::class, \Sylius\Bundle\CoreBundle\Security\UserImpersonatorInterface::class);
}
