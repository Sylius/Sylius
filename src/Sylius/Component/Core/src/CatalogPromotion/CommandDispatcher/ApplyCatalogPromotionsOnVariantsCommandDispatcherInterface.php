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

namespace Sylius\Core\CatalogPromotion\CommandDispatcher;

interface ApplyCatalogPromotionsOnVariantsCommandDispatcherInterface
{
    /** @param array<string> $variantsCodes */
    public function updateVariants(array $variantsCodes): void;
}

if (!interface_exists(\Sylius\Bundle\CoreBundle\CatalogPromotion\CommandDispatcher\ApplyCatalogPromotionsOnVariantsCommandDispatcherInterface::class, false)) {
    class_alias(ApplyCatalogPromotionsOnVariantsCommandDispatcherInterface::class, \Sylius\Bundle\CoreBundle\CatalogPromotion\CommandDispatcher\ApplyCatalogPromotionsOnVariantsCommandDispatcherInterface::class);
}
