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

namespace Sylius\Component\Core\Event;

class_exists(\Sylius\Core\Event\ProductVariantCreated::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Core\Event\ProductVariantCreated" instead. */
    class ProductVariantCreated extends \Sylius\Core\Event\ProductVariantCreated
    {
    }
}
