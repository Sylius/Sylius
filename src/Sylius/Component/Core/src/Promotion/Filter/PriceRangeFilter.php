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

namespace Sylius\Core\Promotion\Filter;

use Sylius\Core\Calculator\ProductVariantPricesCalculatorInterface;
use Sylius\Core\Model\ProductVariantInterface;
use Webmozart\Assert\Assert;

final class PriceRangeFilter implements FilterInterface
{
    public function __construct(private ProductVariantPricesCalculatorInterface $productVariantPricesCalculator)
    {
    }

    public function filter(array $items, array $configuration): array
    {
        if (!$this->isConfigured($configuration)) {
            return $items;
        }

        Assert::keyExists($configuration, 'channel');

        $filteredItems = [];
        foreach ($items as $item) {
            if ($this->isItemVariantInPriceRange($item->getVariant(), $configuration)) {
                $filteredItems[] = $item;
            }
        }

        return $filteredItems;
    }

    /** @param array<string, mixed> $configuration */
    private function isItemVariantInPriceRange(ProductVariantInterface $variant, array $configuration): bool
    {
        $price = $this->productVariantPricesCalculator->calculate($variant, ['channel' => $configuration['channel']]);

        $priceRange = $configuration['filters']['price_range_filter'];
        if (isset($priceRange['min'], $priceRange['max'])) {
            return $priceRange['min'] <= $price && $priceRange['max'] >= $price;
        }

        return
            (!isset($priceRange['min']) && $priceRange['max'] >= $price) ||
            (!isset($priceRange['max']) && $priceRange['min'] <= $price)
        ;
    }

    /** @param array<string, mixed> $configuration */
    private function isConfigured(array $configuration): bool
    {
        return
            isset($configuration['filters']['price_range_filter']['min']) ||
            isset($configuration['filters']['price_range_filter']['max'])
        ;
    }
}

if (!class_exists(\Sylius\Component\Core\Promotion\Filter\PriceRangeFilter::class, false)) {
    class_alias(PriceRangeFilter::class, \Sylius\Component\Core\Promotion\Filter\PriceRangeFilter::class);
}
