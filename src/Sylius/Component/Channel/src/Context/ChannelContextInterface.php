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

namespace Sylius\Channel\Context;

use Sylius\Channel\Model\ChannelInterface;

interface ChannelContextInterface
{
    /**
     * @throws ChannelNotFoundException
     */
    public function getChannel(): ChannelInterface;
}

if (!interface_exists(\Sylius\Component\Channel\Context\ChannelContextInterface::class, false)) {
    class_alias(ChannelContextInterface::class, \Sylius\Component\Channel\Context\ChannelContextInterface::class);
}
