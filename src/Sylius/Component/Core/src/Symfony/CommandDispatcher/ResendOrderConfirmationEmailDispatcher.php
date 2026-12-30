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

use Sylius\Core\Command\ResendOrderConfirmationEmail;
use Sylius\Core\CommandDispatcher\ResendOrderConfirmationEmailDispatcherInterface;
use Sylius\Core\Model\OrderInterface;
use Symfony\Component\Messenger\MessageBusInterface;

final class ResendOrderConfirmationEmailDispatcher implements ResendOrderConfirmationEmailDispatcherInterface
{
    public function __construct(private MessageBusInterface $messageBus)
    {
    }

    public function dispatch(OrderInterface $order): void
    {
        $orderTokenValue = $order->getTokenValue();
        if (null === $orderTokenValue) {
            throw new \InvalidArgumentException('Order token value cannot be null.');
        }

        $this->messageBus->dispatch(new ResendOrderConfirmationEmail($orderTokenValue));
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\CommandDispatcher\ResendOrderConfirmationEmailDispatcher::class, false)) {
    class_alias(ResendOrderConfirmationEmailDispatcher::class, \Sylius\Bundle\CoreBundle\CommandDispatcher\ResendOrderConfirmationEmailDispatcher::class);
}
