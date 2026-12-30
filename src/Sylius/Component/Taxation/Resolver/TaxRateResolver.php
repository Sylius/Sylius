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

namespace Sylius\Component\Taxation\Resolver;

class_exists(\Sylius\Taxation\Resolver\TaxRateResolver::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Taxation\Resolver\TaxRateResolver" instead. */
    class TaxRateResolver extends \Sylius\Taxation\Resolver\TaxRateResolver
    {
    }
}
