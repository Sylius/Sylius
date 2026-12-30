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

namespace Sylius\Payment\CommandProvider;

interface ServiceProviderAwareCommandProviderInterface extends PaymentRequestCommandProviderInterface
{
    public function getCommandProvider(string $index): ?PaymentRequestCommandProviderInterface;

    /** @return string[] */
    public function getCommandProviderIndexes(): array;
}

if (!interface_exists(\Sylius\Bundle\PaymentBundle\CommandProvider\ServiceProviderAwareCommandProviderInterface::class, false)) {
    class_alias(ServiceProviderAwareCommandProviderInterface::class, \Sylius\Bundle\PaymentBundle\CommandProvider\ServiceProviderAwareCommandProviderInterface::class);
}
