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

namespace Sylius\Order\NumberGenerator;

use Sylius\Order\Model\OrderInterface;

interface OrderNumberGeneratorInterface
{
    public function generate(OrderInterface $order): string;
}

if (!interface_exists(\Sylius\Bundle\OrderBundle\NumberGenerator\OrderNumberGeneratorInterface::class, false)) {
    class_alias(OrderNumberGeneratorInterface::class, \Sylius\Bundle\OrderBundle\NumberGenerator\OrderNumberGeneratorInterface::class);
}
