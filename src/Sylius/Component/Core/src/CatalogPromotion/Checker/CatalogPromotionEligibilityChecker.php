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

use Sylius\Bundle\PromotionBundle\Criteria\CriteriaInterface;
use Sylius\Core\Model\CatalogPromotionInterface;

final class CatalogPromotionEligibilityChecker implements CatalogPromotionEligibilityCheckerInterface
{
    /** @param iterable<CriteriaInterface> $defaultCriteria */
    public function __construct(private iterable $defaultCriteria = [])
    {
    }

    public function isCatalogPromotionEligible(CatalogPromotionInterface $catalogPromotion): bool
    {
        foreach ($this->defaultCriteria as $criterion) {
            if (!$criterion->verify($catalogPromotion)) {
                return false;
            }
        }

        return true;
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\CatalogPromotion\Checker\CatalogPromotionEligibilityChecker::class, false)) {
    class_alias(CatalogPromotionEligibilityChecker::class, \Sylius\Bundle\CoreBundle\CatalogPromotion\Checker\CatalogPromotionEligibilityChecker::class);
}
