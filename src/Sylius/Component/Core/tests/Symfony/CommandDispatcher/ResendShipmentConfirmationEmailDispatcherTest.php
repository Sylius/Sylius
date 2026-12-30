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

namespace Tests\Sylius\Core\Symfony\CommandDispatcher;

use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Sylius\Core\Command\ResendShipmentConfirmationEmail;
use Sylius\Core\Model\ShipmentInterface;
use Sylius\Core\Symfony\CommandDispatcher\ResendShipmentConfirmationEmailDispatcher;
use Symfony\Component\Messenger\Envelope;
use Symfony\Component\Messenger\MessageBusInterface;

#[AllowMockObjectsWithoutExpectations]
final class ResendShipmentConfirmationEmailDispatcherTest extends TestCase
{
    private MessageBusInterface&MockObject $messageBus;

    private ResendShipmentConfirmationEmailDispatcher $resendShipmentConfirmationEmailDispatcher;

    protected function setUp(): void
    {
        $this->messageBus = $this->createMock(MessageBusInterface::class);
        $this->resendShipmentConfirmationEmailDispatcher = new ResendShipmentConfirmationEmailDispatcher($this->messageBus);
    }

    public function testDispatchesAResendConfirmationEmail(): void
    {
        $shipment = $this->createMock(ShipmentInterface::class);

        $shipment->expects($this->once())->method('getId')->willReturn(12);

        $message = new ResendShipmentConfirmationEmail(12);

        $this->messageBus
            ->expects($this->once())
            ->method('dispatch')
            ->with($message)
            ->willReturn(new Envelope($message))
        ;

        $this->resendShipmentConfirmationEmailDispatcher->dispatch($shipment);
    }
}
