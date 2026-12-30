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

namespace Sylius\Core\Checker;

use Sylius\Component\Taxonomy\Model\TaxonInterface;
use Sylius\Core\Model\ChannelInterface;
use Sylius\Core\Model\ChannelPriceHistoryConfigInterface;
use Sylius\Core\Model\ProductInterface;
use Sylius\Core\Model\ProductVariantInterface;
use Webmozart\Assert\Assert;

final class ProductVariantLowestPriceDisplayChecker implements ProductVariantLowestPriceDisplayCheckerInterface
{
    public function isLowestPriceDisplayable(ProductVariantInterface $productVariant, array $context): bool
    {
        Assert::keyExists($context, 'channel');
        $channel = $context['channel'];
        Assert::isInstanceOf($channel, ChannelInterface::class);
        /** @var ChannelPriceHistoryConfigInterface|null $channelPriceHistoryConfig */
        $channelPriceHistoryConfig = $channel->getChannelPriceHistoryConfig();

        if (
            null === $channelPriceHistoryConfig ||
            !$channelPriceHistoryConfig->isLowestPriceForDiscountedProductsVisible()
        ) {
            return false;
        }

        /** @var ProductInterface $product */
        $product = $productVariant->getProduct();
        $taxons = $product->getTaxons();
        if ($taxons->isEmpty()) {
            return true;
        }

        $excludedTaxons = $channelPriceHistoryConfig->getTaxonsExcludedFromShowingLowestPrice();
        if ($excludedTaxons->isEmpty()) {
            return true;
        }

        return !$this->isAnyTaxonExcluded($taxons->toArray(), $excludedTaxons->toArray());
    }

    /**
     * @param TaxonInterface[] $excludedTaxons
     * @param TaxonInterface[] $taxons
     */
    private function isAnyTaxonExcluded(array $taxons, array $excludedTaxons): bool
    {
        if ($this->isCommonPart($taxons, $excludedTaxons)) {
            return true;
        }

        foreach ($excludedTaxons as $excludedTaxon) {
            $children = $excludedTaxon->getChildren();
            if (!$children->isEmpty()) {
                if ($this->isAnyTaxonExcluded($taxons, $children->toArray())) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * @param TaxonInterface[] $firstArray
     * @param TaxonInterface[] $secondArray
     */
    private function isCommonPart(array $firstArray, array $secondArray): bool
    {
        return 0 < count(array_uintersect(
            $firstArray,
            $secondArray,
            fn (TaxonInterface $firstTaxon, TaxonInterface $secondTaxon): int => $firstTaxon->getCode() <=> $secondTaxon->getCode(),
        ));
    }
}

if (!class_exists(\Sylius\Component\Core\Checker\ProductVariantLowestPriceDisplayChecker::class, false)) {
    class_alias(ProductVariantLowestPriceDisplayChecker::class, \Sylius\Component\Core\Checker\ProductVariantLowestPriceDisplayChecker::class);
}
