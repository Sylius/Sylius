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

use Sylius\Component\Channel\Model\ChannelInterface;
use Sylius\Component\Locale\Context\LocaleNotFoundException;
use Sylius\Resource\Storage\StorageInterface;

final class LocaleStorage implements LocaleStorageInterface
{
    public function __construct(private StorageInterface $storage)
    {
    }

    public function set(ChannelInterface $channel, string $localeCode): void
    {
        $this->storage->set($this->provideKey($channel), $localeCode);
    }

    public function get(ChannelInterface $channel): string
    {
        $localeCode = $this->storage->get($this->provideKey($channel));
        if (null === $localeCode) {
            throw new LocaleNotFoundException('No locale is set for current channel!');
        }

        return $localeCode;
    }

    private function provideKey(ChannelInterface $channel): string
    {
        return '_locale_' . $channel->getCode();
    }
}

if (!class_exists(\Sylius\Component\Core\Locale\LocaleStorage::class, false)) {
    class_alias(LocaleStorage::class, \Sylius\Component\Core\Locale\LocaleStorage::class);
}
