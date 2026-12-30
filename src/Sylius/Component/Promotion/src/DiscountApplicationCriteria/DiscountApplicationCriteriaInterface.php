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

namespace Sylius\Promotion\DiscountApplicationCriteria;

use Sylius\Promotion\Model\CatalogPromotionInterface;

interface DiscountApplicationCriteriaInterface
{
    /** @param array<string, mixed> $context */
    public function isApplicable(CatalogPromotionInterface $catalogPromotion, array $context): bool;
}

if (!interface_exists(\Sylius\Bundle\PromotionBundle\DiscountApplicationCriteria\DiscountApplicationCriteriaInterface::class, false)) {
    class_alias(DiscountApplicationCriteriaInterface::class, \Sylius\Bundle\PromotionBundle\DiscountApplicationCriteria\DiscountApplicationCriteriaInterface::class);
}
