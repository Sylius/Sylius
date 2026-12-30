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

namespace Sylius\Payment\Generator;

use Sylius\Payment\Model\PaymentMethodInterface;

final readonly class GatewayNameGenerator implements GatewayNameGeneratorInterface
{
    public function generate(PaymentMethodInterface $paymentMethod): ?string
    {
        $paymentMethodCode = $paymentMethod->getCode();
        if (null === $paymentMethodCode) {
            return null;
        }

        return strtolower(str_replace([' ', '-', '\''], '_', $paymentMethodCode));
    }
}

if (!class_exists(\Sylius\Bundle\PaymentBundle\Generator\GatewayNameGenerator::class, false)) {
    class_alias(GatewayNameGenerator::class, \Sylius\Bundle\PaymentBundle\Generator\GatewayNameGenerator::class);
}
