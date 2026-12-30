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

namespace Sylius\Core\Symfony\CommandHandler;

use Sylius\Core\Command\ResendShipmentConfirmationEmail;
use Sylius\Core\Mailer\ShipmentEmailManagerInterface;
use Sylius\Core\Model\ShipmentInterface;
use Sylius\Resource\Doctrine\Persistence\RepositoryInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final class ResendShipmentConfirmationEmailHandler
{
    /** @param RepositoryInterface<ShipmentInterface> $shipmentRepository */
    public function __construct(
        private RepositoryInterface $shipmentRepository,
        private ShipmentEmailManagerInterface $shipmentEmailManager,
    ) {
    }

    public function __invoke(ResendShipmentConfirmationEmail $resendShipmentConfirmationEmail): void
    {
        /** @var ShipmentInterface|null $shipment */
        $shipment = $this->shipmentRepository->find($resendShipmentConfirmationEmail->shipmentId);
        if (null === $shipment) {
            throw new NotFoundHttpException(sprintf('Shipment with id "%s" does not exist.', $resendShipmentConfirmationEmail->shipmentId));
        }

        $this->shipmentEmailManager->resendConfirmationEmail($shipment);
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\CommandHandler\ResendShipmentConfirmationEmailHandler::class, false)) {
    class_alias(ResendShipmentConfirmationEmailHandler::class, \Sylius\Bundle\CoreBundle\CommandHandler\ResendShipmentConfirmationEmailHandler::class);
}
