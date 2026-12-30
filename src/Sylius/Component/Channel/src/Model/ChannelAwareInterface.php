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

namespace Sylius\Channel\Model;

interface ChannelAwareInterface
{
    public function getChannel(): ?ChannelInterface;

    public function setChannel(?ChannelInterface $channel): void;
}

if (!interface_exists(\Sylius\Component\Channel\Model\ChannelAwareInterface::class, false)) {
    class_alias(ChannelAwareInterface::class, \Sylius\Component\Channel\Model\ChannelAwareInterface::class);
}
