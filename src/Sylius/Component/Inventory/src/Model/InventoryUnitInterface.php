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

namespace Sylius\Inventory\Model;

use Sylius\Resource\Model\ResourceInterface;

interface InventoryUnitInterface extends ResourceInterface
{
    public function getStockable(): ?StockableInterface;
}

if (!interface_exists(\Sylius\Component\Inventory\Model\InventoryUnitInterface::class, false)) {
    class_alias(InventoryUnitInterface::class, \Sylius\Component\Inventory\Model\InventoryUnitInterface::class);
}
