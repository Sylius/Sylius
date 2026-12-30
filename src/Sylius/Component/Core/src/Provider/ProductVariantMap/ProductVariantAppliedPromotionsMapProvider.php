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

use Sylius\Core\Model\ChannelInterface;
use Sylius\Core\Model\ProductVariantInterface;

final class ProductVariantAppliedPromotionsMapProvider implements ProductVariantMapProviderInterface
{
    public function provide(ProductVariantInterface $variant, array $context): array
    {
        return [
            'applied_promotions' => $variant->getAppliedPromotionsForChannel($context['channel'])->toArray(),
        ];
    }

    /** @param array<string, mixed> $context */
    public function supports(ProductVariantInterface $variant, array $context): bool
    {
        return
            isset($context['channel']) &&
            $context['channel'] instanceof ChannelInterface &&
            !$variant->getAppliedPromotionsForChannel($context['channel'])->isEmpty()
        ;
    }
}

if (!class_exists(\Sylius\Component\Core\Provider\ProductVariantMap\ProductVariantAppliedPromotionsMapProvider::class, false)) {
    class_alias(ProductVariantAppliedPromotionsMapProvider::class, \Sylius\Component\Core\Provider\ProductVariantMap\ProductVariantAppliedPromotionsMapProvider::class);
}
