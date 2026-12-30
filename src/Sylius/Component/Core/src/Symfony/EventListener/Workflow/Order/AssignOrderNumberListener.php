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

use Sylius\Bundle\OrderBundle\NumberAssigner\OrderNumberAssignerInterface;
use Sylius\Core\Model\OrderInterface;
use Symfony\Component\Workflow\Event\TransitionEvent;
use Webmozart\Assert\Assert;

final class AssignOrderNumberListener
{
    public function __construct(private OrderNumberAssignerInterface $orderNumberAssigner)
    {
    }

    public function __invoke(TransitionEvent $event): void
    {
        /** @var OrderInterface $order */
        $order = $event->getSubject();
        Assert::isInstanceOf($order, OrderInterface::class);

        $this->orderNumberAssigner->assignNumber($order);
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\EventListener\Workflow\Order\AssignOrderNumberListener::class, false)) {
    class_alias(AssignOrderNumberListener::class, \Sylius\Bundle\CoreBundle\EventListener\Workflow\Order\AssignOrderNumberListener::class);
}
