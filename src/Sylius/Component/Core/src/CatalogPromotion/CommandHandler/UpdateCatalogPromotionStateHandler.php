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

use Sylius\Core\CatalogPromotion\Command\UpdateCatalogPromotionState;
use Sylius\Core\CatalogPromotion\Processor\CatalogPromotionStateProcessorInterface;
use Sylius\Core\Model\CatalogPromotionInterface;
use Sylius\Resource\Doctrine\Persistence\RepositoryInterface;

final class UpdateCatalogPromotionStateHandler
{
    /** @param RepositoryInterface<CatalogPromotionInterface> $catalogPromotionRepository */
    public function __construct(
        private CatalogPromotionStateProcessorInterface $catalogPromotionStateProcessor,
        private RepositoryInterface $catalogPromotionRepository,
    ) {
    }

    public function __invoke(UpdateCatalogPromotionState $command): void
    {
        /** @var CatalogPromotionInterface|null $catalogPromotion */
        $catalogPromotion = $this->catalogPromotionRepository->findOneBy(['code' => $command->code]);
        if (null === $catalogPromotion) {
            return;
        }

        $this->catalogPromotionStateProcessor->process($catalogPromotion);
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\CatalogPromotion\CommandHandler\UpdateCatalogPromotionStateHandler::class, false)) {
    class_alias(UpdateCatalogPromotionStateHandler::class, \Sylius\Bundle\CoreBundle\CatalogPromotion\CommandHandler\UpdateCatalogPromotionStateHandler::class);
}
