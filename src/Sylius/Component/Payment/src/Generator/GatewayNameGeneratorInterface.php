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

interface GatewayNameGeneratorInterface
{
    public function generate(PaymentMethodInterface $paymentMethod): ?string;
}

if (!interface_exists(\Sylius\Bundle\PaymentBundle\Generator\GatewayNameGeneratorInterface::class, false)) {
    class_alias(GatewayNameGeneratorInterface::class, \Sylius\Bundle\PaymentBundle\Generator\GatewayNameGeneratorInterface::class);
}
