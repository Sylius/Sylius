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

namespace Sylius\Core\Statistics\Registry;

use Sylius\Core\Statistics\Provider\OrdersTotals\OrdersTotalsProviderInterface;

interface OrdersTotalsProviderRegistryInterface
{
    public function getByType(string $type): OrdersTotalsProviderInterface;
}

if (!interface_exists(\Sylius\Component\Core\Statistics\Registry\OrdersTotalsProviderRegistryInterface::class, false)) {
    class_alias(OrdersTotalsProviderRegistryInterface::class, \Sylius\Component\Core\Statistics\Registry\OrdersTotalsProviderRegistryInterface::class);
}
