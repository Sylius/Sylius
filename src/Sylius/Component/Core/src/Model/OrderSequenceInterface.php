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

namespace Sylius\Core\Model;

use Sylius\Component\Order\Model\OrderSequenceInterface as BaseOrderSequenceInterface;
use Sylius\Resource\Model\VersionedInterface;

interface OrderSequenceInterface extends BaseOrderSequenceInterface, VersionedInterface
{
}

if (!interface_exists(\Sylius\Component\Core\Model\OrderSequenceInterface::class, false)) {
    class_alias(OrderSequenceInterface::class, \Sylius\Component\Core\Model\OrderSequenceInterface::class);
}
