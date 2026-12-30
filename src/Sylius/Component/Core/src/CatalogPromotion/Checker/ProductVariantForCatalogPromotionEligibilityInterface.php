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

namespace Sylius\Core\CatalogPromotion\Checker;

use Sylius\Core\Model\CatalogPromotionInterface;
use Sylius\Core\Model\ProductVariantInterface;

interface ProductVariantForCatalogPromotionEligibilityInterface
{
    public function isApplicableOnVariant(CatalogPromotionInterface $promotion, ProductVariantInterface $variant): bool;
}

if (!interface_exists(\Sylius\Bundle\CoreBundle\CatalogPromotion\Checker\ProductVariantForCatalogPromotionEligibilityInterface::class, false)) {
    class_alias(ProductVariantForCatalogPromotionEligibilityInterface::class, \Sylius\Bundle\CoreBundle\CatalogPromotion\Checker\ProductVariantForCatalogPromotionEligibilityInterface::class);
}
