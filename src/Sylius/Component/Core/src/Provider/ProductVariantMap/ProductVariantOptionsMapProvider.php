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

use Sylius\Core\Model\ProductVariantInterface;

final class ProductVariantOptionsMapProvider implements ProductVariantMapProviderInterface
{
    public function provide(ProductVariantInterface $variant, array $context): array
    {
        $data = [];
        foreach ($variant->getOptionValues() as $optionValue) {
            $data[$optionValue->getOptionCode()] = $optionValue->getCode();
        }

        return $data;
    }

    /** @param array<string, mixed> $context */
    public function supports(ProductVariantInterface $variant, array $context): bool
    {
        return !$variant->getOptionValues()->isEmpty();
    }
}

if (!class_exists(\Sylius\Component\Core\Provider\ProductVariantMap\ProductVariantOptionsMapProvider::class, false)) {
    class_alias(ProductVariantOptionsMapProvider::class, \Sylius\Component\Core\Provider\ProductVariantMap\ProductVariantOptionsMapProvider::class);
}
