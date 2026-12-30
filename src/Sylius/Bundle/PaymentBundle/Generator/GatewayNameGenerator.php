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

namespace Sylius\Bundle\PaymentBundle\Generator;

class_exists(\Sylius\Payment\Generator\GatewayNameGenerator::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Payment\Generator\GatewayNameGenerator" instead. */
    final readonly class GatewayNameGenerator extends \Sylius\Payment\Generator\GatewayNameGenerator
    {
    }
}
