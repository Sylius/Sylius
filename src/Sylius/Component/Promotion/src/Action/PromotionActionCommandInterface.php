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

namespace Sylius\Promotion\Action;

use Sylius\Promotion\Model\PromotionInterface;
use Sylius\Promotion\Model\PromotionSubjectInterface;

interface PromotionActionCommandInterface
{
    /** @param array<string, mixed> $configuration */
    public function execute(PromotionSubjectInterface $subject, array $configuration, PromotionInterface $promotion): bool;

    /** @param array<string, mixed> $configuration */
    public function revert(PromotionSubjectInterface $subject, array $configuration, PromotionInterface $promotion): void;
}

if (!interface_exists(\Sylius\Component\Promotion\Action\PromotionActionCommandInterface::class, false)) {
    class_alias(PromotionActionCommandInterface::class, \Sylius\Component\Promotion\Action\PromotionActionCommandInterface::class);
}
