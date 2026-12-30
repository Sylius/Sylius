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

namespace Sylius\Order\Adder;

use Sylius\Order\Command\AddToCartCommandInterface;

interface CartItemAdderInterface
{
    public function add(AddToCartCommandInterface $addToCartCommand): void;
}

if (!interface_exists(\Sylius\Bundle\OrderBundle\Adder\CartItemAdderInterface::class, false)) {
    class_alias(CartItemAdderInterface::class, \Sylius\Bundle\OrderBundle\Adder\CartItemAdderInterface::class);
}
