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

namespace Sylius\Channel\Attribute;

#[\Attribute(\Attribute::TARGET_CLASS)]
final class AsRequestBasedChannelResolver
{
    public const SERVICE_TAG = 'sylius.context.channel.request_based.resolver';

    public function __construct(private int $priority = 0)
    {
    }

    public function getPriority(): int
    {
        return $this->priority;
    }
}

if (!class_exists(\Sylius\Bundle\ChannelBundle\Attribute\AsRequestBasedChannelResolver::class, false)) {
    class_alias(AsRequestBasedChannelResolver::class, \Sylius\Bundle\ChannelBundle\Attribute\AsRequestBasedChannelResolver::class);
}
