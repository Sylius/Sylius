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

namespace Sylius\Core\Model;

use Sylius\Component\Channel\Model\ChannelsAwareInterface;
use Sylius\Component\Payment\Model\PaymentMethodInterface as BasePaymentMethodInterface;

interface PaymentMethodInterface extends BasePaymentMethodInterface, ChannelsAwareInterface
{
}

if (!interface_exists(\Sylius\Component\Core\Model\PaymentMethodInterface::class, false)) {
    class_alias(PaymentMethodInterface::class, \Sylius\Component\Core\Model\PaymentMethodInterface::class);
}
