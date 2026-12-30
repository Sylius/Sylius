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

namespace Sylius\Channel\Checker;

use Sylius\Channel\Model\ChannelInterface;

interface ChannelDeletionCheckerInterface
{
    public function isDeletable(ChannelInterface $channel): bool;
}

if (!interface_exists(\Sylius\Component\Channel\Checker\ChannelDeletionCheckerInterface::class, false)) {
    class_alias(ChannelDeletionCheckerInterface::class, \Sylius\Component\Channel\Checker\ChannelDeletionCheckerInterface::class);
}
