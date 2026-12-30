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

namespace Sylius\Order\Symfony\Adder;

use Doctrine\Persistence\ObjectManager;
use Sylius\Order\Adder\CartItemAdderInterface;
use Sylius\Order\Command\AddToCartCommandInterface;
use Sylius\Order\SyliusCartEvents;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\EventDispatcher\GenericEvent;

final readonly class CartItemAdder implements CartItemAdderInterface
{
    public function __construct(
        private EventDispatcherInterface $eventDispatcher,
        private ObjectManager $orderManager,
    ) {
    }

    public function add(AddToCartCommandInterface $addToCartCommand): void
    {
        $this->eventDispatcher->dispatch(new GenericEvent($addToCartCommand), SyliusCartEvents::CART_ITEM_ADD);

        $this->orderManager->persist($addToCartCommand->getCart());
        $this->orderManager->flush();

        $this->eventDispatcher->dispatch(new GenericEvent($addToCartCommand), SyliusCartEvents::CART_ITEM_POST_ADD);
    }
}

if (!class_exists(\Sylius\Bundle\OrderBundle\Adder\CartItemAdder::class, false)) {
    class_alias(CartItemAdder::class, \Sylius\Bundle\OrderBundle\Adder\CartItemAdder::class);
}
