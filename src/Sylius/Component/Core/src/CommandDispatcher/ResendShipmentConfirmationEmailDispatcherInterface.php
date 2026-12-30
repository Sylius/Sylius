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

namespace Sylius\Core\CommandDispatcher;

use Sylius\Core\Model\ShipmentInterface;

interface ResendShipmentConfirmationEmailDispatcherInterface
{
    public function dispatch(ShipmentInterface $shipment): void;
}

if (!interface_exists(\Sylius\Bundle\CoreBundle\CommandDispatcher\ResendShipmentConfirmationEmailDispatcherInterface::class, false)) {
    class_alias(ResendShipmentConfirmationEmailDispatcherInterface::class, \Sylius\Bundle\CoreBundle\CommandDispatcher\ResendShipmentConfirmationEmailDispatcherInterface::class);
}
