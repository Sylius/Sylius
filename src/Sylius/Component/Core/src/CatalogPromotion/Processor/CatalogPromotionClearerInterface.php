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

use Sylius\Core\Model\ProductVariantInterface;

interface CatalogPromotionClearerInterface
{
    public function clearVariant(ProductVariantInterface $variant): void;
}

if (!interface_exists(\Sylius\Bundle\CoreBundle\CatalogPromotion\Processor\CatalogPromotionClearerInterface::class, false)) {
    class_alias(CatalogPromotionClearerInterface::class, \Sylius\Bundle\CoreBundle\CatalogPromotion\Processor\CatalogPromotionClearerInterface::class);
}
