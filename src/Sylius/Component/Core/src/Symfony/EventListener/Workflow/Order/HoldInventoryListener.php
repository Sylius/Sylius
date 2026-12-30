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

namespace Sylius\Core\Symfony\EventListener\Workflow\Order;

use Sylius\Core\Inventory\Operator\OrderInventoryOperatorInterface;
use Sylius\Core\Model\OrderInterface;
use Symfony\Component\Workflow\Event\CompletedEvent;
use Webmozart\Assert\Assert;

final class HoldInventoryListener
{
    public function __construct(private OrderInventoryOperatorInterface $orderInventoryOperator)
    {
    }

    public function __invoke(CompletedEvent $event): void
    {
        /** @var OrderInterface $order */
        $order = $event->getSubject();
        Assert::isInstanceOf($order, OrderInterface::class);

        $this->orderInventoryOperator->hold($order);
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\EventListener\Workflow\Order\HoldInventoryListener::class, false)) {
    class_alias(HoldInventoryListener::class, \Sylius\Bundle\CoreBundle\EventListener\Workflow\Order\HoldInventoryListener::class);
}
