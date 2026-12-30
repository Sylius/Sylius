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

namespace Sylius\Payment\Symfony\Provider;

interface ServiceProviderAwareProviderInterface extends HttpResponseProviderInterface
{
    public function getHttpResponseProvider(string $index): ?HttpResponseProviderInterface;

    /** @return string[] */
    public function getProviderIndexes(): array;
}

if (!interface_exists(\Sylius\Bundle\PaymentBundle\Provider\ServiceProviderAwareProviderInterface::class, false)) {
    class_alias(ServiceProviderAwareProviderInterface::class, \Sylius\Bundle\PaymentBundle\Provider\ServiceProviderAwareProviderInterface::class);
}
