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

namespace Sylius\Core\Currency\Context;

use Sylius\Component\Channel\Context\ChannelContextInterface;
use Sylius\Component\Currency\Context\CurrencyContextInterface;
use Sylius\Component\Currency\Context\CurrencyNotFoundException;
use Sylius\Component\Currency\Model\CurrencyInterface;
use Sylius\Core\Model\ChannelInterface;

final class ChannelAwareCurrencyContext implements CurrencyContextInterface
{
    public function __construct(private CurrencyContextInterface $currencyContext, private ChannelContextInterface $channelContext)
    {
    }

    public function getCurrencyCode(): string
    {
        /** @var ChannelInterface $channel */
        $channel = $this->channelContext->getChannel();

        try {
            $currencyCode = $this->currencyContext->getCurrencyCode();

            if (!$this->isAvailableCurrency($currencyCode, $channel)) {
                return $channel->getBaseCurrency()->getCode();
            }

            return $currencyCode;
        } catch (CurrencyNotFoundException) {
            return $channel->getBaseCurrency()->getCode();
        }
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

if (!class_exists(\Sylius\Component\Core\Currency\Context\ChannelAwareCurrencyContext::class, false)) {
    class_alias(ChannelAwareCurrencyContext::class, \Sylius\Component\Core\Currency\Context\ChannelAwareCurrencyContext::class);
}
