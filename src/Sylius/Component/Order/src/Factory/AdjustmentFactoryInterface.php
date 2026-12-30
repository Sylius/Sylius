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

namespace Sylius\Order\Factory;

use Sylius\Order\Model\AdjustmentInterface;
use Sylius\Resource\Factory\FactoryInterface;

/**
 * @template T of AdjustmentInterface
 *
 * @extends FactoryInterface<T>
 */
interface AdjustmentFactoryInterface extends FactoryInterface
{
    /** @param array<mixed> $details */
    public function createWithData(
        string $type,
        string $label,
        int $amount,
        bool $neutral = false,
        array $details = [],
    ): AdjustmentInterface;
}

if (!interface_exists(\Sylius\Component\Order\Factory\AdjustmentFactoryInterface::class, false)) {
    class_alias(AdjustmentFactoryInterface::class, \Sylius\Component\Order\Factory\AdjustmentFactoryInterface::class);
}
