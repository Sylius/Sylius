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
 * @implements AdjustmentFactoryInterface<T>
 */
class AdjustmentFactory implements AdjustmentFactoryInterface
{
    /** @param FactoryInterface<T> $adjustmentFactory */
    public function __construct(private FactoryInterface $adjustmentFactory)
    {
    }

    public function createNew(): AdjustmentInterface
    {
        return $this->adjustmentFactory->createNew();
    }

    /** @param array<mixed> $details */
    public function createWithData(
        string $type,
        string $label,
        int $amount,
        bool $neutral = false,
        array $details = [],
    ): AdjustmentInterface {
        $adjustment = $this->createNew();
        $adjustment->setType($type);
        $adjustment->setLabel($label);
        $adjustment->setAmount($amount);
        $adjustment->setNeutral($neutral);
        $adjustment->setDetails($details);

        return $adjustment;
    }
}

if (!class_exists(\Sylius\Component\Order\Factory\AdjustmentFactory::class, false)) {
    class_alias(AdjustmentFactory::class, \Sylius\Component\Order\Factory\AdjustmentFactory::class);
}
