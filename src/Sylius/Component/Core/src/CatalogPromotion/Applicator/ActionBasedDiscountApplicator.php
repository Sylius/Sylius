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

use Sylius\Bundle\PromotionBundle\DiscountApplicationCriteria\DiscountApplicationCriteriaInterface;
use Sylius\Component\Promotion\Model\CatalogPromotionActionInterface;
use Sylius\Core\CatalogPromotion\Calculator\CatalogPromotionPriceCalculatorInterface;
use Sylius\Core\Exception\ActionBasedPriceCalculatorNotFoundException;
use Sylius\Core\Model\CatalogPromotionInterface;
use Sylius\Core\Model\ChannelPricingInterface;

final class ActionBasedDiscountApplicator implements ActionBasedDiscountApplicatorInterface
{
    /** @param iterable<DiscountApplicationCriteriaInterface> $discountApplicatorCriteria */
    public function __construct(
        private CatalogPromotionPriceCalculatorInterface $priceCalculator,
        private iterable $discountApplicatorCriteria,
    ) {
    }

    public function applyDiscountOnChannelPricing(
        CatalogPromotionInterface $catalogPromotion,
        CatalogPromotionActionInterface $action,
        ChannelPricingInterface $channelPricing,
    ): void {
        foreach ($this->discountApplicatorCriteria as $applicatorCriterion) {
            if (!$applicatorCriterion->isApplicable($catalogPromotion, ['channelPricing' => $channelPricing, 'action' => $action])) {
                return;
            }
        }

        if ($channelPricing->getAppliedPromotions()->isEmpty() && $channelPricing->getOriginalPrice() !== null) {
            $channelPricing->setPrice($channelPricing->getOriginalPrice());
        }

        try {
            $price = $this->priceCalculator->calculate($channelPricing, $action);
        } catch (ActionBasedPriceCalculatorNotFoundException) {
            return;
        }

        if (null === $channelPricing->getOriginalPrice()) {
            $channelPricing->setOriginalPrice($channelPricing->getPrice());
        }

        $channelPricing->setPrice($price);
        $channelPricing->addAppliedPromotion($catalogPromotion);
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\CatalogPromotion\Applicator\ActionBasedDiscountApplicator::class, false)) {
    class_alias(ActionBasedDiscountApplicator::class, \Sylius\Bundle\CoreBundle\CatalogPromotion\Applicator\ActionBasedDiscountApplicator::class);
}
