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

namespace Sylius\Core\CatalogPromotion\Processor;

use Sylius\Core\Model\ChannelPricingInterface;
use Sylius\Core\Model\ProductVariantInterface;

final class CatalogPromotionClearer implements CatalogPromotionClearerInterface
{
    public function clearVariant(ProductVariantInterface $variant): void
    {
        foreach ($variant->getChannelPricings() as $channelPricing) {
            $this->clearChannelPricing($channelPricing);
        }
    }

    private function clearChannelPricing(ChannelPricingInterface $channelPricing): void
    {
        if ($channelPricing->getAppliedPromotions()->isEmpty()) {
            return;
        }

        if ($channelPricing->getOriginalPrice() !== null) {
            $channelPricing->setPrice($channelPricing->getOriginalPrice());
        }
        $channelPricing->clearAppliedPromotions();
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\CatalogPromotion\Processor\CatalogPromotionClearer::class, false)) {
    class_alias(CatalogPromotionClearer::class, \Sylius\Bundle\CoreBundle\CatalogPromotion\Processor\CatalogPromotionClearer::class);
}
