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

namespace Sylius\Bundle\CurrencyBundle\Doctrine\ORM;

class_exists(\Sylius\Currency\Doctrine\ORM\ExchangeRateRepository::class);

if (false) {
    /**
     * @deprecated since Sylius 2.4, use "\Sylius\Currency\Doctrine\ORM\ExchangeRateRepository" instead.
     *
     * @template T of \Sylius\Currency\Model\ExchangeRateInterface
     *
     * @extends \Sylius\Currency\Doctrine\ORM\ExchangeRateRepository<T>
     */
    class ExchangeRateRepository extends \Sylius\Currency\Doctrine\ORM\ExchangeRateRepository
    {
    }
}
