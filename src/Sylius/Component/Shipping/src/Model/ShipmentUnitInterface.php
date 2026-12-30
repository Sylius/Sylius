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

namespace Sylius\Shipping\Model;

use Sylius\Resource\Model\ResourceInterface;
use Sylius\Resource\Model\TimestampableInterface;

interface ShipmentUnitInterface extends TimestampableInterface, ResourceInterface
{
    public function getShipment(): ?ShipmentInterface;

    public function setShipment(?ShipmentInterface $shipment): void;

    public function getShippable(): ?ShippableInterface;
}

if (!interface_exists(\Sylius\Component\Shipping\Model\ShipmentUnitInterface::class, false)) {
    class_alias(ShipmentUnitInterface::class, \Sylius\Component\Shipping\Model\ShipmentUnitInterface::class);
}
