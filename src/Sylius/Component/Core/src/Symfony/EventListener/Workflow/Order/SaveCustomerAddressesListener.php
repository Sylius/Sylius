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

use Sylius\Core\Customer\OrderAddressesSaverInterface;
use Sylius\Core\Model\OrderInterface;
use Symfony\Component\Workflow\Event\CompletedEvent;
use Webmozart\Assert\Assert;

final class SaveCustomerAddressesListener
{
    public function __construct(private OrderAddressesSaverInterface $orderAddressesSaver)
    {
    }

    public function __invoke(CompletedEvent $event): void
    {
        /** @var OrderInterface $order */
        $order = $event->getSubject();
        Assert::isInstanceOf($order, OrderInterface::class);

        $this->orderAddressesSaver->saveAddresses($order);
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\EventListener\Workflow\Order\SaveCustomerAddressesListener::class, false)) {
    class_alias(SaveCustomerAddressesListener::class, \Sylius\Bundle\CoreBundle\EventListener\Workflow\Order\SaveCustomerAddressesListener::class);
}
