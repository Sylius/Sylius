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

use Sylius\Core\Model\ChannelInterface;

interface DeliveryTimeProviderInterface
{
    /**
     * @param array<string,mixed> $context
     *
     * @return array{minimumDays:int, maximumDays:int}|null
     */
    public function provide(ChannelInterface $channel, array $context = []): ?array;
}

if (!interface_exists(\Sylius\Bundle\CoreBundle\Provider\DeliveryTimeProviderInterface::class, false)) {
    class_alias(DeliveryTimeProviderInterface::class, \Sylius\Bundle\CoreBundle\Provider\DeliveryTimeProviderInterface::class);
}
