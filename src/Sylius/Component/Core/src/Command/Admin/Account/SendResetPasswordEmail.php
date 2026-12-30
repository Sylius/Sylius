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

namespace Sylius\Core\Command\Admin\Account;

class SendResetPasswordEmail
{
    public function __construct(public string $email, public string $localeCode)
    {
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\Command\Admin\Account\SendResetPasswordEmail::class, false)) {
    class_alias(SendResetPasswordEmail::class, \Sylius\Bundle\CoreBundle\Command\Admin\Account\SendResetPasswordEmail::class);
}
