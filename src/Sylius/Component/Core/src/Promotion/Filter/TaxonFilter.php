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

use Sylius\Core\Model\ProductInterface;

final class TaxonFilter implements FilterInterface
{
    public function filter(array $items, array $configuration): array
    {
        if (empty($configuration['filters']['taxons_filter']['taxons'])) {
            return $items;
        }

        $filteredItems = [];
        foreach ($items as $item) {
            if ($this->hasProductValidTaxon($item->getProduct(), $configuration['filters']['taxons_filter']['taxons'])) {
                $filteredItems[] = $item;
            }
        }

        return $filteredItems;
    }

    /** @param string[] $taxonCodes */
    private function hasProductValidTaxon(ProductInterface $product, array $taxonCodes): bool
    {
        foreach ($product->getTaxons() as $taxon) {
            if (in_array($taxon->getCode(), $taxonCodes, true)) {
                return true;
            }
        }

        return false;
    }
}

if (!class_exists(\Sylius\Component\Core\Promotion\Filter\TaxonFilter::class, false)) {
    class_alias(TaxonFilter::class, \Sylius\Component\Core\Promotion\Filter\TaxonFilter::class);
}
