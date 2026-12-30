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

namespace Sylius\Core\Attribute;

#[\Attribute(\Attribute::TARGET_CLASS)]
final class AsCatalogPromotionApplicatorCriteria
{
    public const SERVICE_TAG = 'sylius.catalog_promotion.applicator_criteria';

    public function __construct(
        private int $priority = 0,
    ) {
    }

    public function getPriority(): int
    {
        return $this->priority;
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\Attribute\AsCatalogPromotionApplicatorCriteria::class, false)) {
    class_alias(AsCatalogPromotionApplicatorCriteria::class, \Sylius\Bundle\CoreBundle\Attribute\AsCatalogPromotionApplicatorCriteria::class);
}
