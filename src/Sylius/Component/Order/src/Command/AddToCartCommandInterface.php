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

namespace Sylius\Order\Command;

use Sylius\Order\Model\OrderInterface;
use Sylius\Order\Model\OrderItemInterface;

interface AddToCartCommandInterface
{
    public function getCart(): OrderInterface;

    public function getCartItem(): OrderItemInterface;
}

if (!interface_exists(\Sylius\Bundle\OrderBundle\Controller\AddToCartCommandInterface::class, false)) {
    class_alias(AddToCartCommandInterface::class, \Sylius\Bundle\OrderBundle\Controller\AddToCartCommandInterface::class);
}
