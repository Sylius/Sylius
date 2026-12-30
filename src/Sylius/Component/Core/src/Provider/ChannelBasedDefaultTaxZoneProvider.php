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

namespace Sylius\Core\Provider;

use Sylius\Component\Addressing\Model\ZoneInterface;
use Sylius\Core\Model\OrderInterface;

final class ChannelBasedDefaultTaxZoneProvider implements ZoneProviderInterface
{
    public function getZone(OrderInterface $order): ?ZoneInterface
    {
        return $order->getChannel()->getDefaultTaxZone();
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\Provider\ChannelBasedDefaultTaxZoneProvider::class, false)) {
    class_alias(ChannelBasedDefaultTaxZoneProvider::class, \Sylius\Bundle\CoreBundle\Provider\ChannelBasedDefaultTaxZoneProvider::class);
}
