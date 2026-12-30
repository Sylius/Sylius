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

namespace Sylius\Payment\Checker;

use Sylius\Payment\Model\GatewayConfigInterface;

/** @experimental */
interface GatewayConfigEncryptionCheckerInterface
{
    public function isEncryptionEnabled(GatewayConfigInterface $gatewayConfig): bool;
}

if (!interface_exists(\Sylius\Bundle\PaymentBundle\Checker\GatewayConfigEncryptionCheckerInterface::class, false)) {
    class_alias(GatewayConfigEncryptionCheckerInterface::class, \Sylius\Bundle\PaymentBundle\Checker\GatewayConfigEncryptionCheckerInterface::class);
}
