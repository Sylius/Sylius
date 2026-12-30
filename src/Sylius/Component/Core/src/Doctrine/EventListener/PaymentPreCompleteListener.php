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

namespace Sylius\Core\Doctrine\EventListener;

use Sylius\Component\Inventory\Checker\AvailabilityCheckerInterface;
use Sylius\Core\Inventory\Checker\OrderItemAvailabilityCheckerInterface;
use Sylius\Core\Model\PaymentInterface;
use Sylius\Core\Model\ProductVariantInterface;
use Sylius\Resource\Symfony\EventDispatcher\GenericEvent;

final class PaymentPreCompleteListener
{
    public function __construct(
        private AvailabilityCheckerInterface|OrderItemAvailabilityCheckerInterface $availabilityChecker,
    ) {
    }

    public function checkStockAvailability(GenericEvent $event): void
    {
        /** @var PaymentInterface $payment */
        $payment = $event->getSubject();
        $orderItems = $payment->getOrder()->getItems();

        foreach ($orderItems as $orderItem) {
            $variant = $orderItem->getVariant();

            if ($this->availabilityChecker instanceof OrderItemAvailabilityCheckerInterface) {
                if (!$this->availabilityChecker->isReservedStockSufficient($orderItem)) {
                    $this->stopEvent($event, $variant->getCode());

                    break;
                }

                continue;
            }

            if (!$this->isStockSufficient($variant, $orderItem->getQuantity())) {
                $this->stopEvent($event, $variant->getCode());

                break;
            }
        }
    }

    private function isStockSufficient(ProductVariantInterface $variant, int $quantity): bool
    {
        if (!$variant->isTracked()) {
            return true;
        }

        return
            $variant->getOnHold() - $quantity >= 0 &&
            $variant->getOnHand() - $quantity >= 0
        ;
    }

    private function stopEvent(GenericEvent $event, string $variantCode): void
    {
        $event->setMessageType('error');
        $event->setMessage('sylius.resource.payment.cannot_be_completed');
        $event->setMessageParameters(['%productVariantCode%' => $variantCode]);
        $event->stopPropagation();
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\EventListener\PaymentPreCompleteListener::class, false)) {
    class_alias(PaymentPreCompleteListener::class, \Sylius\Bundle\CoreBundle\EventListener\PaymentPreCompleteListener::class);
}
