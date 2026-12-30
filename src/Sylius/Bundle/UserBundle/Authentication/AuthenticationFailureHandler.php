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

namespace Sylius\Bundle\UserBundle\Authentication;

class_exists(\Sylius\User\Symfony\Authentication\AuthenticationFailureHandler::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\User\Symfony\Authentication\AuthenticationFailureHandler" instead. */
    final class AuthenticationFailureHandler extends \Sylius\User\Symfony\Authentication\AuthenticationFailureHandler
    {
    }
}
