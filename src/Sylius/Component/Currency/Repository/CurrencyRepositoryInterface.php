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

interface_exists(\Sylius\Currency\Repository\CurrencyRepositoryInterface::class);

if (false) {
    /**
     * @deprecated since Sylius 2.4, use "\Sylius\Currency\Repository\CurrencyRepositoryInterface" instead.
     *
     * @template T of \Sylius\Currency\Model\CurrencyInterface
     *
     * @extends \Sylius\Currency\Repository\CurrencyRepositoryInterface<T>
     */
    interface CurrencyRepositoryInterface extends \Sylius\Currency\Repository\CurrencyRepositoryInterface
    {
    }
}
