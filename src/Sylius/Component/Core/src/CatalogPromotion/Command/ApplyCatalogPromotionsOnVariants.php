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

namespace Sylius\Core\CatalogPromotion\Command;

final class ApplyCatalogPromotionsOnVariants
{
    /** @param array<string> $variantsCodes */
    public function __construct(public array $variantsCodes)
    {
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\CatalogPromotion\Command\ApplyCatalogPromotionsOnVariants::class, false)) {
    class_alias(ApplyCatalogPromotionsOnVariants::class, \Sylius\Bundle\CoreBundle\CatalogPromotion\Command\ApplyCatalogPromotionsOnVariants::class);
}
