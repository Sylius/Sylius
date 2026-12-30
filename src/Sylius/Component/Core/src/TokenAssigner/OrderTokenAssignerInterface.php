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

namespace Sylius\Core\TokenAssigner;

use Sylius\Core\Model\OrderInterface;

interface OrderTokenAssignerInterface
{
    public function assignTokenValue(OrderInterface $order): void;

    public function assignTokenValueIfNotSet(OrderInterface $order): void;
}

if (!interface_exists(\Sylius\Component\Core\TokenAssigner\OrderTokenAssignerInterface::class, false)) {
    class_alias(OrderTokenAssignerInterface::class, \Sylius\Component\Core\TokenAssigner\OrderTokenAssignerInterface::class);
}
