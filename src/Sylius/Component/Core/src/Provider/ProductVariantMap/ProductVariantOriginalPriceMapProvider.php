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

namespace Sylius\Core\Provider\ProductVariantMap;

use Sylius\Core\Calculator\CatalogPricesCalculatorInterface;
use Sylius\Core\Calculator\ProductVariantPricesCalculatorInterface;
use Sylius\Core\Model\ChannelInterface;
use Sylius\Core\Model\ProductVariantInterface;

final class ProductVariantOriginalPriceMapProvider implements ProductVariantMapProviderInterface
{
    public function __construct(
        private CatalogPricesCalculatorInterface|ProductVariantPricesCalculatorInterface $calculator,
    ) {
        if (!$this->calculator instanceof CatalogPricesCalculatorInterface) {
            trigger_deprecation(
                'sylius/sylius',
                '2.3',
                'Passing an instance of "%s" as $calculator is deprecated. It will require "%s" since Sylius 3.0.',
                ProductVariantPricesCalculatorInterface::class,
                CatalogPricesCalculatorInterface::class,
            );
        }
    }

    public function provide(ProductVariantInterface $variant, array $context): array
    {
        return [
            'original-price' => $this->calculator->calculateOriginal($variant, $context),
        ];
    }

    /** @param array<string, mixed> $context */
    public function supports(ProductVariantInterface $variant, array $context): bool
    {
        return
            isset($context['channel']) &&
            $context['channel'] instanceof ChannelInterface &&
            null !== $variant->getChannelPricingForChannel($context['channel']) &&
            $this->isPriceLowerThanOriginalPrice($variant, $context)
        ;
    }

    /** @param array<string, mixed> $context */
    private function isPriceLowerThanOriginalPrice(ProductVariantInterface $variant, array $context): bool
    {
        return
            $this->calculator->calculate($variant, $context) <
            $this->calculator->calculateOriginal($variant, $context)
        ;
    }
}

if (!class_exists(\Sylius\Component\Core\Provider\ProductVariantMap\ProductVariantOriginalPriceMapProvider::class, false)) {
    class_alias(ProductVariantOriginalPriceMapProvider::class, \Sylius\Component\Core\Provider\ProductVariantMap\ProductVariantOriginalPriceMapProvider::class);
}
