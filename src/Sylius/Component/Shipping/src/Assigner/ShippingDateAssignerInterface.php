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

namespace Sylius\Shipping\Assigner;

use Sylius\Shipping\Model\ShipmentInterface;

interface ShippingDateAssignerInterface
{
    public function assign(ShipmentInterface $shipment): void;
}

if (!interface_exists(\Sylius\Bundle\ShippingBundle\Assigner\ShippingDateAssignerInterface::class, false)) {
    class_alias(ShippingDateAssignerInterface::class, \Sylius\Bundle\ShippingBundle\Assigner\ShippingDateAssignerInterface::class);
}
