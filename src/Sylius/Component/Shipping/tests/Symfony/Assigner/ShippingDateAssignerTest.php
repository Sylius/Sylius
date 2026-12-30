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

namespace Tests\Sylius\Shipping\Symfony\Assigner;

use DateTimeImmutable;
use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Sylius\Shipping\Assigner\ShippingDateAssignerInterface;
use Sylius\Shipping\Model\ShipmentInterface;
use Sylius\Shipping\Symfony\Assigner\ShippingDateAssigner;
use Symfony\Component\Clock\ClockInterface;

#[AllowMockObjectsWithoutExpectations]
final class ShippingDateAssignerTest extends TestCase
{
    private ClockInterface&MockObject $clock;

    private ShippingDateAssigner $shippingDateAssigner;

    protected function setUp(): void
    {
        $this->clock = $this->createMock(ClockInterface::class);
        $this->shippingDateAssigner = new ShippingDateAssigner($this->clock);
    }

    public function testImplementsAShippingDateAssignerInterface(): void
    {
        $this->assertInstanceOf(ShippingDateAssignerInterface::class, $this->shippingDateAssigner);
    }

    public function testAssignsAShippedAtDateToAShipment(): void
    {
        /** @var ShipmentInterface&MockObject $shipment */
        $shipment = $this->createMock(ShipmentInterface::class);

        $this->clock->expects($this->once())->method('now')->willReturn(new DateTimeImmutable('20-05-2019 20:20:20'));
        $shipment->expects($this->once())->method('setShippedAt')->with(new \DateTime('20-05-2019 20:20:20'));

        $this->shippingDateAssigner->assign($shipment);
    }
}
