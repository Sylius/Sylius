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

use Sylius\Component\User\Repository\UserRepositoryInterface;
use Sylius\Core\Command\Admin\Account\SendResetPasswordEmail;
use Sylius\Core\Mailer\ResetPasswordEmailManagerInterface;
use Sylius\Core\Model\AdminUserInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Webmozart\Assert\Assert;

#[AsMessageHandler]
final class SendResetPasswordEmailHandler
{
    /**
     * @param UserRepositoryInterface<AdminUserInterface> $userRepository
     */
    public function __construct(
        private UserRepositoryInterface $userRepository,
        private ResetPasswordEmailManagerInterface $resetPasswordEmailManager,
    ) {
    }

    public function __invoke(SendResetPasswordEmail $sendResetPasswordEmail): void
    {
        $adminUser = $this->userRepository->findOneByEmail($sendResetPasswordEmail->email);
        Assert::notNull($adminUser);

        $this->resetPasswordEmailManager->sendAdminResetPasswordEmail($adminUser, $sendResetPasswordEmail->localeCode);
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\CommandHandler\Admin\Account\SendResetPasswordEmailHandler::class, false)) {
    class_alias(SendResetPasswordEmailHandler::class, \Sylius\Bundle\CoreBundle\CommandHandler\Admin\Account\SendResetPasswordEmailHandler::class);
}
