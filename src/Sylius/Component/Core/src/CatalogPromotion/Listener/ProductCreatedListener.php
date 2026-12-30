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
use Sylius\Core\CatalogPromotion\Processor\ProductCatalogPromotionsProcessorInterface;
use Sylius\Core\Event\ProductCreated;
use Sylius\Core\Model\ProductInterface;
use Sylius\Core\Repository\ProductRepositoryInterface;

final class ProductCreatedListener
{
    public function __construct(
        private ProductRepositoryInterface $productRepository,
        private ProductCatalogPromotionsProcessorInterface $productCatalogPromotionsProcessor,
        private EntityManagerInterface $entityManager,
    ) {
    }

    public function __invoke(ProductCreated $event): void
    {
        /** @var ProductInterface|null $product */
        $product = $this->productRepository->findOneBy(['code' => $event->code]);
        if ($product === null) {
            return;
        }

        $this->productCatalogPromotionsProcessor->process($product);

        $this->entityManager->flush();
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\CatalogPromotion\Listener\ProductCreatedListener::class, false)) {
    class_alias(ProductCreatedListener::class, \Sylius\Bundle\CoreBundle\CatalogPromotion\Listener\ProductCreatedListener::class);
}
