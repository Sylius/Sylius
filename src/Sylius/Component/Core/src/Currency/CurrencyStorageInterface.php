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

use Sylius\Component\Currency\Context\CurrencyNotFoundException;
use Sylius\Core\Model\ChannelInterface;

interface CurrencyStorageInterface
{
    public function set(ChannelInterface $channel, string $currencyCode): void;

    /**
     * @throws CurrencyNotFoundException
     */
    public function get(ChannelInterface $channel): ?string;
}

if (!interface_exists(\Sylius\Component\Core\Currency\CurrencyStorageInterface::class, false)) {
    class_alias(CurrencyStorageInterface::class, \Sylius\Component\Core\Currency\CurrencyStorageInterface::class);
}
