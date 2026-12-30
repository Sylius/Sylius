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

namespace Sylius\Core\Symfony\CommandHandler\Admin\Account;

use Sylius\Core\Command\Admin\Account\ResetPassword;
use Sylius\Core\Security\UserPasswordResetterInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final class ResetPasswordHandler
{
    public function __construct(private UserPasswordResetterInterface $userPasswordResetter)
    {
    }

    public function __invoke(ResetPassword $command): void
    {
        $this->userPasswordResetter->reset($command->token, $command->newPassword);
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\CommandHandler\Admin\Account\ResetPasswordHandler::class, false)) {
    class_alias(ResetPasswordHandler::class, \Sylius\Bundle\CoreBundle\CommandHandler\Admin\Account\ResetPasswordHandler::class);
}
