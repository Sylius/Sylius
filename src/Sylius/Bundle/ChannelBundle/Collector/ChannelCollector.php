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

namespace Sylius\Bundle\ChannelBundle\Collector;

class_exists(\Sylius\Channel\Symfony\Collector\ChannelCollector::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Channel\Symfony\Collector\ChannelCollector" instead. */
    final class ChannelCollector extends \Sylius\Channel\Symfony\Collector\ChannelCollector
    {
    }
}
