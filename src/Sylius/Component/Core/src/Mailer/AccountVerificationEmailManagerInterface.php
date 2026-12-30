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

namespace Sylius\Core\Mailer;

use Sylius\Component\Channel\Model\ChannelInterface;
use Sylius\Component\User\Model\UserInterface;

interface AccountVerificationEmailManagerInterface
{
    public function sendAccountVerificationEmail(UserInterface $user, ChannelInterface $channel, string $localeCode): void;
}

if (!interface_exists(\Sylius\Bundle\CoreBundle\Mailer\AccountVerificationEmailManagerInterface::class, false)) {
    class_alias(AccountVerificationEmailManagerInterface::class, \Sylius\Bundle\CoreBundle\Mailer\AccountVerificationEmailManagerInterface::class);
}
