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

namespace Sylius\Bundle\PaymentBundle\Checker;

interface_exists(\Sylius\Payment\Checker\GatewayConfigEncryptionCheckerInterface::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Payment\Checker\GatewayConfigEncryptionCheckerInterface" instead. */
    interface GatewayConfigEncryptionCheckerInterface extends \Sylius\Payment\Checker\GatewayConfigEncryptionCheckerInterface
    {
    }
}
