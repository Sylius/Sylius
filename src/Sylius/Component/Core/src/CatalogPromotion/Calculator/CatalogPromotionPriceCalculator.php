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

namespace Sylius\Core\CatalogPromotion\Calculator;

use Sylius\Component\Promotion\Model\CatalogPromotionActionInterface;
use Sylius\Core\Exception\ActionBasedPriceCalculatorNotFoundException;
use Sylius\Core\Model\ChannelPricingInterface;

final class CatalogPromotionPriceCalculator implements CatalogPromotionPriceCalculatorInterface
{
    /** @param iterable<ActionBasedPriceCalculatorInterface> $priceCalculators */
    public function __construct(private iterable $priceCalculators)
    {
    }

    public function calculate(ChannelPricingInterface $channelPricing, CatalogPromotionActionInterface $action): int
    {
        foreach ($this->priceCalculators as $calculator) {
            if ($calculator->supports($action)) {
                return $calculator->calculate($channelPricing, $action);
            }
        }

        throw new ActionBasedPriceCalculatorNotFoundException();
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\CatalogPromotion\Calculator\CatalogPromotionPriceCalculator::class, false)) {
    class_alias(CatalogPromotionPriceCalculator::class, \Sylius\Bundle\CoreBundle\CatalogPromotion\Calculator\CatalogPromotionPriceCalculator::class);
}
