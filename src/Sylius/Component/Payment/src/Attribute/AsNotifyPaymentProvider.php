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

namespace Sylius\Payment\Attribute;

#[\Attribute(\Attribute::TARGET_CLASS)]
final class AsNotifyPaymentProvider
{
    public const SERVICE_TAG = 'sylius.payment_request.payment_notify_provider';

    public function __construct(
        private int $priority = 0,
    ) {
    }

    public function getPriority(): int
    {
        return $this->priority;
    }
}

if (!class_exists(\Sylius\Bundle\PaymentBundle\Attribute\AsNotifyPaymentProvider::class, false)) {
    class_alias(AsNotifyPaymentProvider::class, \Sylius\Bundle\PaymentBundle\Attribute\AsNotifyPaymentProvider::class);
}
