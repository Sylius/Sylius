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

interface CatalogPromotionEligibilityCheckerInterface
{
    public function isCatalogPromotionEligible(CatalogPromotionInterface $catalogPromotion): bool;
}

if (!interface_exists(\Sylius\Bundle\CoreBundle\CatalogPromotion\Checker\CatalogPromotionEligibilityCheckerInterface::class, false)) {
    class_alias(CatalogPromotionEligibilityCheckerInterface::class, \Sylius\Bundle\CoreBundle\CatalogPromotion\Checker\CatalogPromotionEligibilityCheckerInterface::class);
}
