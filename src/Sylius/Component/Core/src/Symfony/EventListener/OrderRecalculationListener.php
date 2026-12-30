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

namespace Sylius\Core\Symfony\EventListener;

use Sylius\Component\Order\Processor\OrderProcessorInterface;
use Sylius\Core\Model\OrderInterface;
use Symfony\Component\EventDispatcher\GenericEvent;
use Webmozart\Assert\Assert;

final class OrderRecalculationListener
{
    public function __construct(private OrderProcessorInterface $orderProcessor)
    {
    }

    /**
     * @throws \InvalidArgumentException
     */
    public function recalculateOrder(GenericEvent $event): void
    {
        $order = $event->getSubject();

        Assert::isInstanceOf($order, OrderInterface::class);

        $this->orderProcessor->process($order);
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\EventListener\OrderRecalculationListener::class, false)) {
    class_alias(OrderRecalculationListener::class, \Sylius\Bundle\CoreBundle\EventListener\OrderRecalculationListener::class);
}
