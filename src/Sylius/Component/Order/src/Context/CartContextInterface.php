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

interface CartContextInterface
{
    /**
     * @throws CartNotFoundException
     */
    public function getCart(): OrderInterface;
}

if (!interface_exists(\Sylius\Component\Order\Context\CartContextInterface::class, false)) {
    class_alias(CartContextInterface::class, \Sylius\Component\Order\Context\CartContextInterface::class);
}
