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

class_exists(\Sylius\Order\Context\CompositeCartContext::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Order\Context\CompositeCartContext" instead. */
    final class CompositeCartContext extends \Sylius\Order\Context\CompositeCartContext
    {
    }
}
