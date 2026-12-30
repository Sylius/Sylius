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

use Sylius\Core\CatalogPromotion\CommandDispatcher\ApplyCatalogPromotionsOnVariantsCommandDispatcherInterface;
use Sylius\Core\Model\ProductVariantInterface;

final class ProductVariantCatalogPromotionsProcessor implements ProductVariantCatalogPromotionsProcessorInterface
{
    public function __construct(
        private ApplyCatalogPromotionsOnVariantsCommandDispatcherInterface $commandDispatcher,
    ) {
    }

    public function process(ProductVariantInterface $variant): void
    {
        $this->commandDispatcher->updateVariants([$variant->getCode()]);
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\CatalogPromotion\Processor\ProductVariantCatalogPromotionsProcessor::class, false)) {
    class_alias(ProductVariantCatalogPromotionsProcessor::class, \Sylius\Bundle\CoreBundle\CatalogPromotion\Processor\ProductVariantCatalogPromotionsProcessor::class);
}
