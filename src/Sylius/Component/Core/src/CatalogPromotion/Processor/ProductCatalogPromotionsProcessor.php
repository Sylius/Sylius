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

use Sylius\Component\Product\Model\ProductVariantInterface;
use Sylius\Core\CatalogPromotion\CommandDispatcher\ApplyCatalogPromotionsOnVariantsCommandDispatcherInterface;
use Sylius\Core\Model\ProductInterface;

final class ProductCatalogPromotionsProcessor implements ProductCatalogPromotionsProcessorInterface
{
    public function __construct(
        private ApplyCatalogPromotionsOnVariantsCommandDispatcherInterface $commandDispatcher,
    ) {
    }

    public function process(ProductInterface $product): void
    {
        $variants = $product->getVariants()->toArray();

        $variantsCodes = array_map(
            fn (ProductVariantInterface $variant): string => $variant->getCode(),
            $variants,
        );

        $this->commandDispatcher->updateVariants($variantsCodes);
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\CatalogPromotion\Processor\ProductCatalogPromotionsProcessor::class, false)) {
    class_alias(ProductCatalogPromotionsProcessor::class, \Sylius\Bundle\CoreBundle\CatalogPromotion\Processor\ProductCatalogPromotionsProcessor::class);
}
