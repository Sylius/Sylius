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

namespace Sylius\User\Symfony\EventListener;

use Sylius\User\Model\UserInterface;
use Sylius\User\Reloader\UserReloaderInterface;
use Symfony\Component\EventDispatcher\GenericEvent;
use Webmozart\Assert\Assert;

final class UserReloaderListener
{
    public function __construct(private UserReloaderInterface $userReloader)
    {
    }

    public function reloadUser(GenericEvent $event): void
    {
        $user = $event->getSubject();

        Assert::isInstanceOf($user, UserInterface::class);

        $this->userReloader->reloadUser($user);
    }
}

if (!class_exists(\Sylius\Bundle\UserBundle\EventListener\UserReloaderListener::class, false)) {
    class_alias(UserReloaderListener::class, \Sylius\Bundle\UserBundle\EventListener\UserReloaderListener::class);
}
