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

final class UpdateCatalogPromotionState
{
    public function __construct(public string $code)
    {
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\CatalogPromotion\Command\UpdateCatalogPromotionState::class, false)) {
    class_alias(UpdateCatalogPromotionState::class, \Sylius\Bundle\CoreBundle\CatalogPromotion\Command\UpdateCatalogPromotionState::class);
}
