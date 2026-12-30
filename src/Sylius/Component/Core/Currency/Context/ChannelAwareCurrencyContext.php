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

namespace Sylius\Component\Core\Currency\Context;

class_exists(\Sylius\Core\Currency\Context\ChannelAwareCurrencyContext::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Core\Currency\Context\ChannelAwareCurrencyContext" instead. */
    final class ChannelAwareCurrencyContext extends \Sylius\Core\Currency\Context\ChannelAwareCurrencyContext
    {
    }
}
