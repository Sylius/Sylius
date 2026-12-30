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

namespace Sylius\Core\Provider;

use Sylius\Core\Model\CatalogPromotionInterface;

interface CatalogPromotionVariantsProviderInterface
{
    /** @return array<mixed> */
    public function provideEligibleVariants(CatalogPromotionInterface $catalogPromotion): array;
}

if (!interface_exists(\Sylius\Component\Core\Provider\CatalogPromotionVariantsProviderInterface::class, false)) {
    class_alias(CatalogPromotionVariantsProviderInterface::class, \Sylius\Component\Core\Provider\CatalogPromotionVariantsProviderInterface::class);
}
