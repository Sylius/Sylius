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

namespace Sylius\Core\CatalogPromotion\Announcer;

use Sylius\Core\Model\CatalogPromotionInterface;

interface CatalogPromotionRemovalAnnouncerInterface
{
    public function dispatchCatalogPromotionRemoval(CatalogPromotionInterface $catalogPromotion): void;
}

if (!interface_exists(\Sylius\Bundle\CoreBundle\CatalogPromotion\Announcer\CatalogPromotionRemovalAnnouncerInterface::class, false)) {
    class_alias(CatalogPromotionRemovalAnnouncerInterface::class, \Sylius\Bundle\CoreBundle\CatalogPromotion\Announcer\CatalogPromotionRemovalAnnouncerInterface::class);
}
