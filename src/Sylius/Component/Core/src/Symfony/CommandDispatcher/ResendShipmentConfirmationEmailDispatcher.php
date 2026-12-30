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

namespace Sylius\Core\Symfony\CommandDispatcher;

use Sylius\Core\Command\ResendShipmentConfirmationEmail;
use Sylius\Core\CommandDispatcher\ResendShipmentConfirmationEmailDispatcherInterface;
use Sylius\Core\Model\ShipmentInterface;
use Symfony\Component\Messenger\MessageBusInterface;

final class ResendShipmentConfirmationEmailDispatcher implements ResendShipmentConfirmationEmailDispatcherInterface
{
    public function __construct(private MessageBusInterface $messageBus)
    {
    }

    public function dispatch(ShipmentInterface $shipment): void
    {
        $this->messageBus->dispatch(new ResendShipmentConfirmationEmail($shipment->getId()));
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\CommandDispatcher\ResendShipmentConfirmationEmailDispatcher::class, false)) {
    class_alias(ResendShipmentConfirmationEmailDispatcher::class, \Sylius\Bundle\CoreBundle\CommandDispatcher\ResendShipmentConfirmationEmailDispatcher::class);
}
