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

namespace Sylius\Core\Statistics\Provider\OrdersTotals;

use Sylius\Core\Statistics\Provider\SalesProviderInterface;

interface OrdersTotalsProviderInterface extends SalesProviderInterface
{
}

if (!interface_exists(\Sylius\Component\Core\Statistics\Provider\OrdersTotals\OrdersTotalsProviderInterface::class, false)) {
    class_alias(OrdersTotalsProviderInterface::class, \Sylius\Component\Core\Statistics\Provider\OrdersTotals\OrdersTotalsProviderInterface::class);
}
