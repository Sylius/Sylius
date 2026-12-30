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

namespace Sylius\Core\Promotion\Applicator;

use Sylius\Component\Promotion\Model\PromotionInterface;
use Sylius\Core\Model\OrderInterface;

interface UnitsPromotionAdjustmentsApplicatorInterface
{
    /**
     * @param array|int[] $adjustmentsAmounts
     */
    public function apply(OrderInterface $order, PromotionInterface $promotion, array $adjustmentsAmounts): void;
}

if (!interface_exists(\Sylius\Component\Core\Promotion\Applicator\UnitsPromotionAdjustmentsApplicatorInterface::class, false)) {
    class_alias(UnitsPromotionAdjustmentsApplicatorInterface::class, \Sylius\Component\Core\Promotion\Applicator\UnitsPromotionAdjustmentsApplicatorInterface::class);
}
