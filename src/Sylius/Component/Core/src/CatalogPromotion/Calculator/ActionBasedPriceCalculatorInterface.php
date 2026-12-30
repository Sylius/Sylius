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
use Sylius\Core\Model\ChannelPricingInterface;

interface ActionBasedPriceCalculatorInterface
{
    public function supports(CatalogPromotionActionInterface $action): bool;

    public function calculate(ChannelPricingInterface $channelPricing, CatalogPromotionActionInterface $action): int;
}

if (!interface_exists(\Sylius\Bundle\CoreBundle\CatalogPromotion\Calculator\ActionBasedPriceCalculatorInterface::class, false)) {
    class_alias(ActionBasedPriceCalculatorInterface::class, \Sylius\Bundle\CoreBundle\CatalogPromotion\Calculator\ActionBasedPriceCalculatorInterface::class);
}
