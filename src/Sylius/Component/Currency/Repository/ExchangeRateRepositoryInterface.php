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

namespace Sylius\Component\Currency\Repository;

interface_exists(\Sylius\Currency\Repository\ExchangeRateRepositoryInterface::class);

if (false) {
    /**
     * @deprecated since Sylius 2.4, use "\Sylius\Currency\Repository\ExchangeRateRepositoryInterface" instead.
     *
     * @template T of \Sylius\Currency\Model\ExchangeRateInterface
     *
     * @extends \Sylius\Currency\Repository\ExchangeRateRepositoryInterface<T>
     */
    interface ExchangeRateRepositoryInterface extends \Sylius\Currency\Repository\ExchangeRateRepositoryInterface
    {
    }
}
