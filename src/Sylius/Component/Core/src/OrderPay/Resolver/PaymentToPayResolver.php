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

namespace Sylius\Core\OrderPay\Resolver;

use Sylius\Core\Model\OrderInterface;
use Sylius\Core\Model\PaymentInterface;

final class PaymentToPayResolver implements PaymentToPayResolverInterface
{
    public function __construct(private string $state)
    {
    }

    public function getPayment(OrderInterface $order): ?PaymentInterface
    {
        return $order->getLastPayment($this->state);
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\OrderPay\Resolver\PaymentToPayResolver::class, false)) {
    class_alias(PaymentToPayResolver::class, \Sylius\Bundle\CoreBundle\OrderPay\Resolver\PaymentToPayResolver::class);
}
