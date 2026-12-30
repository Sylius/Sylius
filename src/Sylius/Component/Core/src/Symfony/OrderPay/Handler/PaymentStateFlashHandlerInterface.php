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

namespace Sylius\Core\Symfony\OrderPay\Handler;

use Symfony\Component\HttpFoundation\Request;

interface PaymentStateFlashHandlerInterface
{
    public function handle(Request $request, string $state): void;
}

if (!interface_exists(\Sylius\Bundle\CoreBundle\OrderPay\Handler\PaymentStateFlashHandlerInterface::class, false)) {
    class_alias(PaymentStateFlashHandlerInterface::class, \Sylius\Bundle\CoreBundle\OrderPay\Handler\PaymentStateFlashHandlerInterface::class);
}
