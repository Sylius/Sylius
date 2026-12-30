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

namespace Sylius\Core\Event;

class ProductVariantUpdated
{
    public function __construct(public string $code)
    {
    }
}

if (!class_exists(\Sylius\Component\Core\Event\ProductVariantUpdated::class, false)) {
    class_alias(ProductVariantUpdated::class, \Sylius\Component\Core\Event\ProductVariantUpdated::class);
}
