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
use Sylius\Core\TokenAssigner\OrderTokenAssignerInterface;
use Symfony\Component\Workflow\Event\TransitionEvent;
use Webmozart\Assert\Assert;

final class AssignOrderTokenListener
{
    public function __construct(private OrderTokenAssignerInterface $orderTokenAssigner)
    {
    }

    public function __invoke(TransitionEvent $event): void
    {
        /** @var OrderInterface $order */
        $order = $event->getSubject();
        Assert::isInstanceOf($order, OrderInterface::class);

        $this->orderTokenAssigner->assignTokenValueIfNotSet($order);
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\EventListener\Workflow\Order\AssignOrderTokenListener::class, false)) {
    class_alias(AssignOrderTokenListener::class, \Sylius\Bundle\CoreBundle\EventListener\Workflow\Order\AssignOrderTokenListener::class);
}
