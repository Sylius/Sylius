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

class RequestResetPasswordEmail
{
    public function __construct(public string $email)
    {
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\Command\Admin\Account\RequestResetPasswordEmail::class, false)) {
    class_alias(RequestResetPasswordEmail::class, \Sylius\Bundle\CoreBundle\Command\Admin\Account\RequestResetPasswordEmail::class);
}
