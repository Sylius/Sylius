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

namespace Sylius\Core\Mailer;

use Sylius\Core\Model\ShipmentInterface;

interface ShipmentEmailManagerInterface
{
    public function sendConfirmationEmail(ShipmentInterface $shipment): void;

    public function resendConfirmationEmail(ShipmentInterface $shipment): void;
}

if (!interface_exists(\Sylius\Bundle\CoreBundle\Mailer\ShipmentEmailManagerInterface::class, false)) {
    class_alias(ShipmentEmailManagerInterface::class, \Sylius\Bundle\CoreBundle\Mailer\ShipmentEmailManagerInterface::class);
}
