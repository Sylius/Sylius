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

namespace Sylius\Core\Storage;

use Sylius\Core\Model\ChannelInterface;
use Sylius\Core\Model\OrderInterface;

interface CartStorageInterface
{
    public function hasForChannel(ChannelInterface $channel): bool;

    public function getForChannel(ChannelInterface $channel): ?OrderInterface;

    public function setForChannel(ChannelInterface $channel, OrderInterface $cart): void;

    public function removeForChannel(ChannelInterface $channel): void;
}

if (!interface_exists(\Sylius\Component\Core\Storage\CartStorageInterface::class, false)) {
    class_alias(CartStorageInterface::class, \Sylius\Component\Core\Storage\CartStorageInterface::class);
}
