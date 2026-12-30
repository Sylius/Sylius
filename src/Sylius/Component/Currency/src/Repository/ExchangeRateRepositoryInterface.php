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

namespace Sylius\Currency\Repository;

use Sylius\Currency\Model\ExchangeRateInterface;
use Sylius\Resource\Doctrine\Persistence\RepositoryInterface;

/**
 * @template T of ExchangeRateInterface
 *
 * @extends RepositoryInterface<T>
 */
interface ExchangeRateRepositoryInterface extends RepositoryInterface
{
    public function findOneWithCurrencyPair(string $firstCurrencyCode, string $secondCurrencyCode): ?ExchangeRateInterface;
}

if (!interface_exists(\Sylius\Component\Currency\Repository\ExchangeRateRepositoryInterface::class, false)) {
    class_alias(ExchangeRateRepositoryInterface::class, \Sylius\Component\Currency\Repository\ExchangeRateRepositoryInterface::class);
}
