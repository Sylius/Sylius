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

use Sylius\Core\Model\OrderInterface;
use Sylius\Core\Order\OrderItemNamesSetterInterface;
use Symfony\Component\Workflow\Event\CompletedEvent;
use Webmozart\Assert\Assert;

final class SetImmutableNamesListener
{
    public function __construct(private OrderItemNamesSetterInterface $orderItemNamesSetter)
    {
    }

    public function __invoke(CompletedEvent $event): void
    {
        /** @var OrderInterface $order */
        $order = $event->getSubject();
        Assert::isInstanceOf($order, OrderInterface::class);

        $this->orderItemNamesSetter->__invoke($order);
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\EventListener\Workflow\Order\SetImmutableNamesListener::class, false)) {
    class_alias(SetImmutableNamesListener::class, \Sylius\Bundle\CoreBundle\EventListener\Workflow\Order\SetImmutableNamesListener::class);
}
