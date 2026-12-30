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

use Sylius\Core\Model\ProductInterface;

interface ProductVariantsMapProviderInterface
{
    /**
     * @param array<string, mixed> $context
     *
     * @return array<array-key, mixed>
     */
    public function provide(ProductInterface $product, array $context): array;
}

if (!interface_exists(\Sylius\Component\Core\Provider\ProductVariantMap\ProductVariantsMapProviderInterface::class, false)) {
    class_alias(ProductVariantsMapProviderInterface::class, \Sylius\Component\Core\Provider\ProductVariantMap\ProductVariantsMapProviderInterface::class);
}
