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

namespace Sylius\Promotion\Factory;

use Sylius\Promotion\Generator\ReadablePromotionCouponGeneratorInstructionInterface;

interface PromotionCouponGeneratorInstructionFactoryInterface
{
    /** @param array<array-key, mixed> $data */
    public function createFromArray(array $data): ReadablePromotionCouponGeneratorInstructionInterface;
}

if (!interface_exists(\Sylius\Component\Promotion\Factory\PromotionCouponGeneratorInstructionFactoryInterface::class, false)) {
    class_alias(PromotionCouponGeneratorInstructionFactoryInterface::class, \Sylius\Component\Promotion\Factory\PromotionCouponGeneratorInstructionFactoryInterface::class);
}
