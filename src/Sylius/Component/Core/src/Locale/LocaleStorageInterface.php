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

namespace Sylius\Core\Locale;

use Sylius\Component\Channel\Context\ChannelNotFoundException;
use Sylius\Component\Channel\Model\ChannelInterface;
use Sylius\Resource\Exception\StorageUnavailableException;

interface LocaleStorageInterface
{
    /**
     * @throws StorageUnavailableException
     */
    public function set(ChannelInterface $channel, string $localeCode): void;

    /**
     * @throws ChannelNotFoundException
     * @throws StorageUnavailableException
     */
    public function get(ChannelInterface $channel): string;
}

if (!interface_exists(\Sylius\Component\Core\Locale\LocaleStorageInterface::class, false)) {
    class_alias(LocaleStorageInterface::class, \Sylius\Component\Core\Locale\LocaleStorageInterface::class);
}
