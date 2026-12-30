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

use Sylius\Currency\Model\CurrencyInterface;
use Sylius\Resource\Doctrine\Persistence\RepositoryInterface;

/**
 * @template T of CurrencyInterface
 *
 * @extends RepositoryInterface<T>
 */
interface CurrencyRepositoryInterface extends RepositoryInterface
{
}

if (!interface_exists(\Sylius\Component\Currency\Repository\CurrencyRepositoryInterface::class, false)) {
    class_alias(CurrencyRepositoryInterface::class, \Sylius\Component\Currency\Repository\CurrencyRepositoryInterface::class);
}
