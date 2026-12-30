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

namespace Sylius\Core\Currency;

use Sylius\Component\Currency\Model\CurrencyInterface;
use Sylius\Core\Model\ChannelInterface;
use Sylius\Resource\Storage\StorageInterface;

final class CurrencyStorage implements CurrencyStorageInterface
{
    public function __construct(private StorageInterface $storage)
    {
    }

    public function set(ChannelInterface $channel, string $currencyCode): void
    {
        if ($this->isBaseCurrency($currencyCode, $channel) || !$this->isAvailableCurrency($currencyCode, $channel)) {
            $this->storage->remove($this->provideKey($channel));

            return;
        }

        $this->storage->set($this->provideKey($channel), $currencyCode);
    }

    public function get(ChannelInterface $channel): ?string
    {
        return $this->storage->get($this->provideKey($channel));
    }

    private function provideKey(ChannelInterface $channel): string
    {
        return '_currency_' . $channel->getCode();
    }

    private function isBaseCurrency(string $currencyCode, ChannelInterface $channel): bool
    {
        return $currencyCode === $channel->getBaseCurrency()->getCode();
    }

    private function isAvailableCurrency(string $currencyCode, ChannelInterface $channel): bool
    {
        $availableCurrencies = array_map(
            function (CurrencyInterface $currency) {
                return $currency->getCode();
            },
            $channel->getCurrencies()->toArray(),
        );

        return in_array($currencyCode, $availableCurrencies, true);
    }
}

if (!class_exists(\Sylius\Component\Core\Currency\CurrencyStorage::class, false)) {
    class_alias(CurrencyStorage::class, \Sylius\Component\Core\Currency\CurrencyStorage::class);
}
