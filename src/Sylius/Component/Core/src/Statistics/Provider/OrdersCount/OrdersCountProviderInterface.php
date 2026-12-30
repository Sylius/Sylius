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

namespace Sylius\Core\Statistics\Provider\OrdersCount;

use Sylius\Core\Statistics\Provider\SalesProviderInterface;

interface OrdersCountProviderInterface extends SalesProviderInterface
{
}

if (!interface_exists(\Sylius\Component\Core\Statistics\Provider\OrdersCount\OrdersCountProviderInterface::class, false)) {
    class_alias(OrdersCountProviderInterface::class, \Sylius\Component\Core\Statistics\Provider\OrdersCount\OrdersCountProviderInterface::class);
}
