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

namespace Sylius\Bundle\ApiBundle\CommandHandler\Account;

use Sylius\Bundle\ApiBundle\Command\Account\SendAccountRegistrationEmail;
use Sylius\Component\Channel\Repository\ChannelRepositoryInterface;
use Sylius\Component\User\Repository\UserRepositoryInterface;
use Sylius\Core\Mailer\AccountRegistrationEmailManagerInterface;
use Sylius\Core\Model\ChannelInterface;
use Sylius\Core\Model\ShopUserInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final class SendAccountRegistrationEmailHandler
{
    public function __construct(
        private UserRepositoryInterface $shopUserRepository,
        private ChannelRepositoryInterface $channelRepository,
        private AccountRegistrationEmailManagerInterface $accountRegistrationEmailManager,
    ) {
    }

    public function __invoke(SendAccountRegistrationEmail $command): void
    {
        /** @var ShopUserInterface $shopUser */
        $shopUser = $this->shopUserRepository->findOneByEmail($command->shopUserEmail);

        /** @var ChannelInterface $channel */
        $channel = $this->channelRepository->findOneByCode($command->channelCode);

        if ($channel->isAccountVerificationRequired() && !$shopUser->isEnabled()) {
            return;
        }

        $this->accountRegistrationEmailManager->sendAccountRegistrationEmail($shopUser, $channel, $command->localeCode);
    }
}
