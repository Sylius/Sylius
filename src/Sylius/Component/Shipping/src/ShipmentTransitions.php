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

namespace Sylius\Shipping;

interface ShipmentTransitions
{
    public const GRAPH = 'sylius_shipment';

    public const TRANSITION_CREATE = 'create';

    public const TRANSITION_SHIP = 'ship';

    public const TRANSITION_CANCEL = 'cancel';
}

if (!interface_exists(\Sylius\Component\Shipping\ShipmentTransitions::class, false)) {
    class_alias(ShipmentTransitions::class, \Sylius\Component\Shipping\ShipmentTransitions::class);
}
