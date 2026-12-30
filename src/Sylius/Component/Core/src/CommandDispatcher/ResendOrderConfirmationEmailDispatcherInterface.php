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

namespace Sylius\Core\CommandDispatcher;

use Sylius\Core\Model\OrderInterface;

interface ResendOrderConfirmationEmailDispatcherInterface
{
    public function dispatch(OrderInterface $order): void;
}

if (!interface_exists(\Sylius\Bundle\CoreBundle\CommandDispatcher\ResendOrderConfirmationEmailDispatcherInterface::class, false)) {
    class_alias(ResendOrderConfirmationEmailDispatcherInterface::class, \Sylius\Bundle\CoreBundle\CommandDispatcher\ResendOrderConfirmationEmailDispatcherInterface::class);
}
