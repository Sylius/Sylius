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

namespace Tests\Sylius\Core\Symfony\Stub;

use Sylius\Component\Promotion\Model\CatalogPromotionActionInterface;
use Sylius\Core\Attribute\AsCatalogPromotionPriceCalculator;
use Sylius\Core\CatalogPromotion\Calculator\CatalogPromotionPriceCalculatorInterface;
use Sylius\Core\Model\ChannelPricingInterface;

#[AsCatalogPromotionPriceCalculator(type: 'custom', priority: 9)]
final class CatalogPromotionPriceCalculatorStub implements CatalogPromotionPriceCalculatorInterface
{
    public function calculate(ChannelPricingInterface $channelPricing, CatalogPromotionActionInterface $action): int
    {
        return 0;
    }
}
