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

interface ResetPasswordEmailManagerInterface
{
    public function sendAdminResetPasswordEmail(UserInterface $user, string $localCode): void;

    public function sendResetPasswordEmail(UserInterface $user, ChannelInterface $channel, string $localCode): void;
}

if (!interface_exists(\Sylius\Bundle\CoreBundle\Mailer\ResetPasswordEmailManagerInterface::class, false)) {
    class_alias(ResetPasswordEmailManagerInterface::class, \Sylius\Bundle\CoreBundle\Mailer\ResetPasswordEmailManagerInterface::class);
}
