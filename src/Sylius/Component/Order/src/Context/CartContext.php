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

namespace Sylius\Order\Context;

use Sylius\Order\Model\OrderInterface;
use Sylius\Resource\Factory\FactoryInterface;

final class CartContext implements CartContextInterface
{
    /** @param FactoryInterface<OrderInterface> $cartFactory */
    public function __construct(private FactoryInterface $cartFactory)
    {
    }

    public function getCart(): OrderInterface
    {
        return $this->cartFactory->createNew();
    }
}

if (!class_exists(\Sylius\Component\Order\Context\CartContext::class, false)) {
    class_alias(CartContext::class, \Sylius\Component\Order\Context\CartContext::class);
}
