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

namespace Sylius\Promotion\Generator;

interface GenerationPolicyInterface
{
    public function isGenerationPossible(ReadablePromotionCouponGeneratorInstructionInterface $instruction): bool;

    public function getPossibleGenerationAmount(ReadablePromotionCouponGeneratorInstructionInterface $instruction): int;
}

if (!interface_exists(\Sylius\Component\Promotion\Generator\GenerationPolicyInterface::class, false)) {
    class_alias(GenerationPolicyInterface::class, \Sylius\Component\Promotion\Generator\GenerationPolicyInterface::class);
}
