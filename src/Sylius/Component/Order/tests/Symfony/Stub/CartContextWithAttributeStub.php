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

namespace Tests\Sylius\Order\Symfony\Stub;

use Sylius\Order\Attribute\AsCartContext;
use Sylius\Order\Context\CartContextInterface;
use Sylius\Order\Model\Order;
use Sylius\Order\Model\OrderInterface;

#[AsCartContext(priority: 20)]
final class CartContextWithAttributeStub implements CartContextInterface
{
    public function getCart(): OrderInterface
    {
        return new Order();
    }
}
