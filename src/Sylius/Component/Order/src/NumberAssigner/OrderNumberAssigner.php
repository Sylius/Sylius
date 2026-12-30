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

namespace Sylius\Order\NumberAssigner;

use Sylius\Order\Model\OrderInterface;
use Sylius\Order\NumberGenerator\OrderNumberGeneratorInterface;

final class OrderNumberAssigner implements OrderNumberAssignerInterface
{
    public function __construct(private OrderNumberGeneratorInterface $numberGenerator)
    {
    }

    public function assignNumber(OrderInterface $order): void
    {
        if (null !== $order->getNumber()) {
            return;
        }

        $order->setNumber($this->numberGenerator->generate($order));
    }
}

if (!class_exists(\Sylius\Bundle\OrderBundle\NumberAssigner\OrderNumberAssigner::class, false)) {
    class_alias(OrderNumberAssigner::class, \Sylius\Bundle\OrderBundle\NumberAssigner\OrderNumberAssigner::class);
}
