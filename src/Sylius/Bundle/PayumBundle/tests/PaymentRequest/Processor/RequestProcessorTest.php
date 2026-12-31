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

namespace Tests\Sylius\Bundle\PayumBundle\PaymentRequest\Processor;

use Payum\Core\GatewayInterface;
use Payum\Core\Payum;
use PHPUnit\Framework\TestCase;
use Sylius\Abstraction\StateMachine\StateMachineInterface;
use Sylius\Bundle\PayumBundle\PaymentRequest\Context\PaymentRequestContext;
use Sylius\Bundle\PayumBundle\PaymentRequest\Processor\RequestProcessor;
use Sylius\Component\Payment\Model\PaymentRequestInterface;

final class RequestProcessorTest extends TestCase
{
    public function testDisablesThePaymentRequestContextEvenWhenTheGatewayThrows(): void
    {
        $gateway = $this->createMock(GatewayInterface::class);
        $gateway->expects($this->once())->method('execute')->willThrowException(new \RuntimeException('Gateway failure'));

        $payum = $this->createMock(Payum::class);
        $payum->method('getGateway')->with('offline')->willReturn($gateway);

        $stateMachine = $this->createMock(StateMachineInterface::class);
        $stateMachine->expects($this->never())->method('apply');

        $context = new PaymentRequestContext();
        $processor = new RequestProcessor($payum, $context, $stateMachine);

        try {
            $processor->process($this->createMock(PaymentRequestInterface::class), new \stdClass(), 'offline');
            $this->fail('Expected RuntimeException was not thrown.');
        } catch (\RuntimeException $exception) {
            $this->assertSame('Gateway failure', $exception->getMessage());
        }

        $this->assertFalse($context->isEnabled());
    }
}
