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

namespace Sylius\Bundle\CoreBundle\PriceHistory\Event;

interface_exists(\Sylius\Core\PriceHistory\Event\OldChannelPricingLogEntriesEvents::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Core\PriceHistory\Event\OldChannelPricingLogEntriesEvents" instead. */
    interface OldChannelPricingLogEntriesEvents extends \Sylius\Core\PriceHistory\Event\OldChannelPricingLogEntriesEvents
    {
    }
}
