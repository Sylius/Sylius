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

use Sylius\Component\Promotion\Model\CatalogPromotionScopeInterface;
use Sylius\Core\Model\ProductVariantInterface;

interface VariantInScopeCheckerInterface
{
    public function inScope(CatalogPromotionScopeInterface $scope, ProductVariantInterface $productVariant): bool;
}

if (!interface_exists(\Sylius\Bundle\CoreBundle\CatalogPromotion\Checker\VariantInScopeCheckerInterface::class, false)) {
    class_alias(VariantInScopeCheckerInterface::class, \Sylius\Bundle\CoreBundle\CatalogPromotion\Checker\VariantInScopeCheckerInterface::class);
}
