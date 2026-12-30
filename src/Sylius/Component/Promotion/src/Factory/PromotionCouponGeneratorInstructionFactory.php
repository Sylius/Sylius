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

use Sylius\Promotion\Generator\PromotionCouponGeneratorInstruction;
use Sylius\Promotion\Generator\ReadablePromotionCouponGeneratorInstructionInterface;

final class PromotionCouponGeneratorInstructionFactory implements PromotionCouponGeneratorInstructionFactoryInterface
{
    public function createFromArray(array $data): ReadablePromotionCouponGeneratorInstructionInterface
    {
        return new PromotionCouponGeneratorInstruction(...$data);
    }
}

if (!class_exists(\Sylius\Component\Promotion\Factory\PromotionCouponGeneratorInstructionFactory::class, false)) {
    class_alias(PromotionCouponGeneratorInstructionFactory::class, \Sylius\Component\Promotion\Factory\PromotionCouponGeneratorInstructionFactory::class);
}
