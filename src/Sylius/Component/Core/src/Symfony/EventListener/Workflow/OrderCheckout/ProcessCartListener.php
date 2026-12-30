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

namespace Sylius\Core\Symfony\EventListener\Workflow\OrderCheckout;

use Sylius\Component\Order\Processor\OrderProcessorInterface;
use Sylius\Core\Model\OrderInterface;
use Symfony\Component\Workflow\Event\CompletedEvent;
use Webmozart\Assert\Assert;

final class ProcessCartListener
{
    public function __construct(private OrderProcessorInterface $orderProcessor)
    {
    }

    public function __invoke(CompletedEvent $event): void
    {
        /** @var OrderInterface $order */
        $order = $event->getSubject();
        Assert::isInstanceOf($order, OrderInterface::class);

        $this->orderProcessor->process($order);
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\EventListener\Workflow\OrderCheckout\ProcessCartListener::class, false)) {
    class_alias(ProcessCartListener::class, \Sylius\Bundle\CoreBundle\EventListener\Workflow\OrderCheckout\ProcessCartListener::class);
}
