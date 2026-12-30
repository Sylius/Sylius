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

namespace Sylius\Core\Locale\Context;

use Sylius\Component\Channel\Context\ChannelContextInterface;
use Sylius\Component\Channel\Context\ChannelNotFoundException;
use Sylius\Component\Locale\Context\LocaleContextInterface;
use Sylius\Component\Locale\Context\LocaleNotFoundException;
use Sylius\Component\Locale\Provider\LocaleProviderInterface;
use Sylius\Core\Locale\LocaleStorageInterface;
use Sylius\Resource\Exception\StorageUnavailableException;

final class StorageBasedLocaleContext implements LocaleContextInterface
{
    public function __construct(
        private ChannelContextInterface $channelContext,
        private LocaleStorageInterface $localeStorage,
        private LocaleProviderInterface $localeProvider,
    ) {
    }

    public function getLocaleCode(): string
    {
        $availableLocalesCodes = $this->localeProvider->getAvailableLocalesCodes();

        try {
            $localeCode = $this->localeStorage->get($this->channelContext->getChannel());
        } catch (ChannelNotFoundException|StorageUnavailableException $exception) {
            throw new LocaleNotFoundException(null, $exception);
        }

        if (!in_array($localeCode, $availableLocalesCodes, true)) {
            throw LocaleNotFoundException::notAvailable($localeCode, $availableLocalesCodes);
        }

        return $localeCode;
    }
}

if (!class_exists(\Sylius\Component\Core\Locale\Context\StorageBasedLocaleContext::class, false)) {
    class_alias(StorageBasedLocaleContext::class, \Sylius\Component\Core\Locale\Context\StorageBasedLocaleContext::class);
}
