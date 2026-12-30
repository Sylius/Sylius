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

namespace Sylius\Core\Context;

use Sylius\Component\Channel\Context\ChannelContextInterface;
use Sylius\Component\Currency\Context\CurrencyContextInterface;
use Sylius\Component\Customer\Context\CustomerContextInterface;
use Sylius\Component\Locale\Context\LocaleContextInterface;

interface ShopperContextInterface extends
    ChannelContextInterface,
    CurrencyContextInterface,
    LocaleContextInterface,
    CustomerContextInterface
{
}

if (!interface_exists(\Sylius\Component\Core\Context\ShopperContextInterface::class, false)) {
    class_alias(ShopperContextInterface::class, \Sylius\Component\Core\Context\ShopperContextInterface::class);
}
