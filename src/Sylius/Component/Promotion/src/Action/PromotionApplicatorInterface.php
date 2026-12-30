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

interface PromotionApplicatorInterface
{
    public function apply(PromotionSubjectInterface $subject, PromotionInterface $promotion): void;

    public function revert(PromotionSubjectInterface $subject, PromotionInterface $promotion): void;
}

if (!interface_exists(\Sylius\Component\Promotion\Action\PromotionApplicatorInterface::class, false)) {
    class_alias(PromotionApplicatorInterface::class, \Sylius\Component\Promotion\Action\PromotionApplicatorInterface::class);
}
