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

namespace Sylius\Bundle\UserBundle\EventListener;

class_exists(\Sylius\User\Symfony\EventListener\UserLastLoginSubscriber::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\User\Symfony\EventListener\UserLastLoginSubscriber" instead. */
    final class UserLastLoginSubscriber extends \Sylius\User\Symfony\EventListener\UserLastLoginSubscriber
    {
    }
}
