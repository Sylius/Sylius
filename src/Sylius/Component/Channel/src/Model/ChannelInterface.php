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

use Sylius\Resource\Model\CodeAwareInterface;
use Sylius\Resource\Model\ResourceInterface;
use Sylius\Resource\Model\TimestampableInterface;
use Sylius\Resource\Model\ToggleableInterface;

interface ChannelInterface extends
    CodeAwareInterface,
    TimestampableInterface,
    ToggleableInterface,
    ResourceInterface
{
    public function getName(): ?string;

    public function setName(?string $name): void;

    public function getDescription(): ?string;

    public function setDescription(?string $description): void;

    public function getHostname(): ?string;

    public function setHostname(?string $hostname): void;

    public function getColor(): ?string;

    public function setColor(?string $color): void;
}

if (!interface_exists(\Sylius\Component\Channel\Model\ChannelInterface::class, false)) {
    class_alias(ChannelInterface::class, \Sylius\Component\Channel\Model\ChannelInterface::class);
}
