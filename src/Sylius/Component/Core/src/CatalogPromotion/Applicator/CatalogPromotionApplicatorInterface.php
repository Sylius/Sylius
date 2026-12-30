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

namespace Sylius\Core\CatalogPromotion\Applicator;

use Sylius\Core\Model\CatalogPromotionInterface;
use Sylius\Core\Model\ProductVariantInterface;

interface CatalogPromotionApplicatorInterface
{
    public function applyOnVariant(ProductVariantInterface $variant, CatalogPromotionInterface $catalogPromotion): void;
}

if (!interface_exists(\Sylius\Bundle\CoreBundle\CatalogPromotion\Applicator\CatalogPromotionApplicatorInterface::class, false)) {
    class_alias(CatalogPromotionApplicatorInterface::class, \Sylius\Bundle\CoreBundle\CatalogPromotion\Applicator\CatalogPromotionApplicatorInterface::class);
}
