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

namespace Sylius\Product\Attribute;

#[\Attribute(\Attribute::TARGET_CLASS)]
final class AsProductVariantResolver
{
    public const SERVICE_TAG = 'sylius.product_variant_resolver';

    public function __construct(private int $priority = 0)
    {
    }

    public function getPriority(): int
    {
        return $this->priority;
    }
}

if (!class_exists(\Sylius\Bundle\ProductBundle\Attribute\AsProductVariantResolver::class, false)) {
    class_alias(AsProductVariantResolver::class, \Sylius\Bundle\ProductBundle\Attribute\AsProductVariantResolver::class);
}
