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

namespace Sylius\User\Symfony\Event;

use Sylius\User\Model\UserInterface;
use Symfony\Contracts\EventDispatcher\Event;

class UserEvent extends Event
{
    public function __construct(private UserInterface $user)
    {
    }

    public function getUser(): UserInterface
    {
        return $this->user;
    }
}

if (!class_exists(\Sylius\Bundle\UserBundle\Event\UserEvent::class, false)) {
    class_alias(UserEvent::class, \Sylius\Bundle\UserBundle\Event\UserEvent::class);
}
