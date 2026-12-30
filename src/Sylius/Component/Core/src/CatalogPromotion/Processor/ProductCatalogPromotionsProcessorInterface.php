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

use Sylius\Core\Model\ProductInterface;

interface ProductCatalogPromotionsProcessorInterface
{
    public function process(ProductInterface $product): void;
}

if (!interface_exists(\Sylius\Bundle\CoreBundle\CatalogPromotion\Processor\ProductCatalogPromotionsProcessorInterface::class, false)) {
    class_alias(ProductCatalogPromotionsProcessorInterface::class, \Sylius\Bundle\CoreBundle\CatalogPromotion\Processor\ProductCatalogPromotionsProcessorInterface::class);
}
