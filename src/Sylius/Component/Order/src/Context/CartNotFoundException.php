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

namespace Sylius\Order\Context;

class CartNotFoundException extends \RuntimeException
{
    public function __construct(?string $message = null, ?\Exception $previousException = null)
    {
        parent::__construct($message ?? 'Sylius was not able to figure out the current cart.', 0, $previousException);
    }
}

if (!class_exists(\Sylius\Component\Order\Context\CartNotFoundException::class, false)) {
    class_alias(CartNotFoundException::class, \Sylius\Component\Order\Context\CartNotFoundException::class);
}
