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

namespace Sylius\Core\CatalogPromotion\Applicator;

use Sylius\Component\Promotion\Model\CatalogPromotionActionInterface;
use Sylius\Core\Model\CatalogPromotionInterface;
use Sylius\Core\Model\ChannelPricingInterface;

interface ActionBasedDiscountApplicatorInterface
{
    public function applyDiscountOnChannelPricing(
        CatalogPromotionInterface $catalogPromotion,
        CatalogPromotionActionInterface $action,
        ChannelPricingInterface $channelPricing,
    ): void;
}

if (!interface_exists(\Sylius\Bundle\CoreBundle\CatalogPromotion\Applicator\ActionBasedDiscountApplicatorInterface::class, false)) {
    class_alias(ActionBasedDiscountApplicatorInterface::class, \Sylius\Bundle\CoreBundle\CatalogPromotion\Applicator\ActionBasedDiscountApplicatorInterface::class);
}
