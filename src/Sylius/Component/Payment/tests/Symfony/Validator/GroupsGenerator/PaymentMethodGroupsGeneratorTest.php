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

namespace Tests\Sylius\Payment\Symfony\Validator\GroupsGenerator;

use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Sylius\Payment\Model\GatewayConfigInterface;
use Sylius\Payment\Model\PaymentMethodInterface;
use Sylius\Payment\Symfony\Validator\GroupsGenerator\GatewayConfigGroupsGeneratorInterface;
use Sylius\Payment\Symfony\Validator\GroupsGenerator\PaymentMethodGroupsGenerator;

#[AllowMockObjectsWithoutExpectations]
final class PaymentMethodGroupsGeneratorTest extends TestCase
{
    private GatewayConfigGroupsGeneratorInterface&MockObject $gatewayConfigGroupsGenerator;

    private PaymentMethodGroupsGenerator $paymentMethodGroupsGenerator;

    private MockObject&PaymentMethodInterface $paymentMethod;

    protected function setUp(): void
    {
        parent::setUp();
        $this->gatewayConfigGroupsGenerator = $this->createMock(GatewayConfigGroupsGeneratorInterface::class);
        $this->paymentMethodGroupsGenerator = new PaymentMethodGroupsGenerator(
            ['sylius'],
            $this->gatewayConfigGroupsGenerator,
        );
        $this->paymentMethod = $this->createMock(PaymentMethodInterface::class);
    }

    public function testReturnsPaymentMethodValidationGroups(): void
    {
        $gatewayConfig = $this->createMock(GatewayConfigInterface::class);

        $this->paymentMethod
            ->method('getGatewayConfig')
            ->willReturn($gatewayConfig);

        $this->gatewayConfigGroupsGenerator
            ->method('__invoke')
            ->with($gatewayConfig)
            ->willReturn(['paypal_express_checkout', 'sylius']);

        $result = ($this->paymentMethodGroupsGenerator)($this->paymentMethod);

        self::assertEquals(['sylius', 'paypal_express_checkout'], $result);
    }

    public function testReturnsDefaultValidationGroupsIfGatewayConfigIsNull(): void
    {
        $this->paymentMethod
            ->method('getGatewayConfig')
            ->willReturn(null);

        $result = ($this->paymentMethodGroupsGenerator)($this->paymentMethod);

        self::assertEquals(['sylius'], $result);
    }
}
