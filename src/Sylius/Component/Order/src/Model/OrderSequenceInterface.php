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

use Sylius\Resource\Model\ResourceInterface;

interface OrderSequenceInterface extends ResourceInterface
{
    public function getIndex(): int;

    public function incrementIndex(): void;
}

if (!interface_exists(\Sylius\Component\Order\Model\OrderSequenceInterface::class, false)) {
    class_alias(OrderSequenceInterface::class, \Sylius\Component\Order\Model\OrderSequenceInterface::class);
}
