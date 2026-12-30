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

namespace Sylius\Component\Core\Cart\Context;

class_exists(\Sylius\Core\Cart\Context\ShopBasedCartContext::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Core\Cart\Context\ShopBasedCartContext" instead. */
    final class ShopBasedCartContext extends \Sylius\Core\Cart\Context\ShopBasedCartContext
    {
    }
}
