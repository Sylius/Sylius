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

namespace Sylius\User\Mailer;

final class Emails
{
    public const RESET_PASSWORD_TOKEN = 'reset_password_token';

    public const EMAIL_VERIFICATION_TOKEN = 'verification_token';
}

if (!class_exists(\Sylius\Bundle\UserBundle\Mailer\Emails::class, false)) {
    class_alias(Emails::class, \Sylius\Bundle\UserBundle\Mailer\Emails::class);
}
