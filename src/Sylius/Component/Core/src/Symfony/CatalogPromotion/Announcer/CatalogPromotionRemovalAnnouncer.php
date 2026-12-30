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

namespace Sylius\Core\Symfony\CatalogPromotion\Announcer;

use Sylius\Core\CatalogPromotion\Announcer\CatalogPromotionRemovalAnnouncerInterface;
use Sylius\Core\CatalogPromotion\Command\DisableCatalogPromotion;
use Sylius\Core\CatalogPromotion\Command\RemoveCatalogPromotion;
use Sylius\Core\CatalogPromotion\Command\UpdateCatalogPromotionState;
use Sylius\Core\Model\CatalogPromotionInterface;
use Symfony\Component\Messenger\MessageBusInterface;

final class CatalogPromotionRemovalAnnouncer implements CatalogPromotionRemovalAnnouncerInterface
{
    public function __construct(private MessageBusInterface $commandBus)
    {
    }

    public function dispatchCatalogPromotionRemoval(CatalogPromotionInterface $catalogPromotion): void
    {
        $this->commandBus->dispatch(new UpdateCatalogPromotionState($catalogPromotion->getCode()));

        if ($catalogPromotion->isEnabled()) {
            $this->commandBus->dispatch(new DisableCatalogPromotion($catalogPromotion->getCode()));
        }

        $this->commandBus->dispatch(new RemoveCatalogPromotion($catalogPromotion->getCode()));
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\CatalogPromotion\Announcer\CatalogPromotionRemovalAnnouncer::class, false)) {
    class_alias(CatalogPromotionRemovalAnnouncer::class, \Sylius\Bundle\CoreBundle\CatalogPromotion\Announcer\CatalogPromotionRemovalAnnouncer::class);
}
