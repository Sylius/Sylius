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

namespace Sylius\Component\Core\StateResolver;

class_exists(\Sylius\Core\StateResolver\CheckoutStateResolver::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Core\StateResolver\CheckoutStateResolver" instead. */
    final class CheckoutStateResolver extends \Sylius\Core\StateResolver\CheckoutStateResolver
    {
    }
}
