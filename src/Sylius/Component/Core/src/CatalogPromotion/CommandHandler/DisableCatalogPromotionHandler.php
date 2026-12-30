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

namespace Sylius\Core\CatalogPromotion\CommandHandler;

use Sylius\Component\Promotion\Repository\CatalogPromotionRepositoryInterface;
use Sylius\Core\CatalogPromotion\Command\DisableCatalogPromotion;
use Sylius\Core\CatalogPromotion\Processor\AllProductVariantsCatalogPromotionsProcessorInterface;
use Sylius\Core\Model\CatalogPromotionInterface;

final class DisableCatalogPromotionHandler
{
    public function __construct(
        private CatalogPromotionRepositoryInterface $catalogPromotionRepository,
        private AllProductVariantsCatalogPromotionsProcessorInterface $allProductVariantsCatalogPromotionsProcessor,
    ) {
    }

    public function __invoke(DisableCatalogPromotion $command): void
    {
        /** @var CatalogPromotionInterface|null $catalogPromotion */
        $catalogPromotion = $this->catalogPromotionRepository->findOneBy(['code' => $command->code]);

        if (null === $catalogPromotion) {
            return;
        }

        $catalogPromotion->disable();
        $this->allProductVariantsCatalogPromotionsProcessor->process();
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\CatalogPromotion\CommandHandler\DisableCatalogPromotionHandler::class, false)) {
    class_alias(DisableCatalogPromotionHandler::class, \Sylius\Bundle\CoreBundle\CatalogPromotion\CommandHandler\DisableCatalogPromotionHandler::class);
}
