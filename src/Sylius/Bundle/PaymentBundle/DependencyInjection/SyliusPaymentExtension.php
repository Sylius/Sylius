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

namespace Sylius\Bundle\PaymentBundle\DependencyInjection;

class_exists(\Sylius\Payment\Symfony\DependencyInjection\SyliusPaymentExtension::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Payment\Symfony\DependencyInjection\SyliusPaymentExtension" instead. */
    final class SyliusPaymentExtension extends \Sylius\Payment\Symfony\DependencyInjection\SyliusPaymentExtension
    {
    }
}
