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

namespace Sylius\Core\Distributor;

use Sylius\Core\Model\ChannelInterface;
use Sylius\Core\Model\OrderItemInterface;

interface MinimumPriceDistributorInterface
{
    /**
     * @param OrderItemInterface[] $orderItems
     *
     * @return int[]
     */
    public function distribute(array $orderItems, int $amount, ChannelInterface $channel, bool $appliesOnDiscounted): array;
}

if (!interface_exists(\Sylius\Component\Core\Distributor\MinimumPriceDistributorInterface::class, false)) {
    class_alias(MinimumPriceDistributorInterface::class, \Sylius\Component\Core\Distributor\MinimumPriceDistributorInterface::class);
}
