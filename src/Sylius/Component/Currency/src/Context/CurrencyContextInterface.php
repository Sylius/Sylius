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

namespace Sylius\Currency\Context;

interface CurrencyContextInterface
{
    /**
     * @throws CurrencyNotFoundException
     */
    public function getCurrencyCode(): string;
}

if (!interface_exists(\Sylius\Component\Currency\Context\CurrencyContextInterface::class, false)) {
    class_alias(CurrencyContextInterface::class, \Sylius\Component\Currency\Context\CurrencyContextInterface::class);
}
