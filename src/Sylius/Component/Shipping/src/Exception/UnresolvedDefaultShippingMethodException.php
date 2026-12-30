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

namespace Sylius\Shipping\Exception;

final class UnresolvedDefaultShippingMethodException extends \Exception
{
    public function __construct()
    {
        parent::__construct('Default shipping method could not be resolved!');
    }
}

if (!class_exists(\Sylius\Component\Shipping\Exception\UnresolvedDefaultShippingMethodException::class, false)) {
    class_alias(UnresolvedDefaultShippingMethodException::class, \Sylius\Component\Shipping\Exception\UnresolvedDefaultShippingMethodException::class);
}
