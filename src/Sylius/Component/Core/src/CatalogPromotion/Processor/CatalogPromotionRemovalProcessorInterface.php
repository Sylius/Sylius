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

namespace Sylius\Core\CatalogPromotion\Processor;

interface CatalogPromotionRemovalProcessorInterface
{
    public function removeCatalogPromotion(string $catalogPromotionCode): void;
}

if (!interface_exists(\Sylius\Bundle\CoreBundle\CatalogPromotion\Processor\CatalogPromotionRemovalProcessorInterface::class, false)) {
    class_alias(CatalogPromotionRemovalProcessorInterface::class, \Sylius\Bundle\CoreBundle\CatalogPromotion\Processor\CatalogPromotionRemovalProcessorInterface::class);
}
