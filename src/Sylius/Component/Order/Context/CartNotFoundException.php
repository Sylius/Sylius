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

namespace Sylius\Component\Order\Context;

class_exists(\Sylius\Order\Context\CartNotFoundException::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Order\Context\CartNotFoundException" instead. */
    class CartNotFoundException extends \Sylius\Order\Context\CartNotFoundException
    {
    }
}
