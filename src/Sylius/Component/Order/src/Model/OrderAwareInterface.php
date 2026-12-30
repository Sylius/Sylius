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

namespace Sylius\Order\Model;

interface OrderAwareInterface
{
    public function getOrder(): ?OrderInterface;

    public function setOrder(?OrderInterface $order): void;
}

if (!interface_exists(\Sylius\Component\Order\Model\OrderAwareInterface::class, false)) {
    class_alias(OrderAwareInterface::class, \Sylius\Component\Order\Model\OrderAwareInterface::class);
}
