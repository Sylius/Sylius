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

namespace Sylius\Currency\Model;

use Sylius\Resource\Model\ResourceInterface;

interface ExchangeRateInterface extends ResourceInterface
{
    public function getRatio(): ?float;

    public function setRatio(?float $ratio): void;

    public function getSourceCurrency(): ?CurrencyInterface;

    public function setSourceCurrency(CurrencyInterface $currency): void;

    public function getTargetCurrency(): ?CurrencyInterface;

    public function setTargetCurrency(CurrencyInterface $currency): void;
}

if (!interface_exists(\Sylius\Component\Currency\Model\ExchangeRateInterface::class, false)) {
    class_alias(ExchangeRateInterface::class, \Sylius\Component\Currency\Model\ExchangeRateInterface::class);
}
