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

namespace Sylius\Core\CatalogPromotion\Listener;

use Doctrine\ORM\EntityManagerInterface;
use Sylius\Core\CatalogPromotion\Processor\ProductVariantCatalogPromotionsProcessorInterface;
use Sylius\Core\Event\ProductVariantUpdated;
use Sylius\Core\Model\ProductVariantInterface;
use Sylius\Core\Repository\ProductVariantRepositoryInterface;

final class ProductVariantUpdatedListener
{
    public function __construct(
        private ProductVariantRepositoryInterface $productVariantRepository,
        private ProductVariantCatalogPromotionsProcessorInterface $productVariantCatalogPromotionsProcessor,
        private EntityManagerInterface $entityManager,
    ) {
    }

    public function __invoke(ProductVariantUpdated $event): void
    {
        /** @var ProductVariantInterface|null $variant */
        $variant = $this->productVariantRepository->findOneBy(['code' => $event->code]);
        if ($variant === null) {
            return;
        }

        $this->productVariantCatalogPromotionsProcessor->process($variant);

        $this->entityManager->flush();
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\CatalogPromotion\Listener\ProductVariantUpdatedListener::class, false)) {
    class_alias(ProductVariantUpdatedListener::class, \Sylius\Bundle\CoreBundle\CatalogPromotion\Listener\ProductVariantUpdatedListener::class);
}
