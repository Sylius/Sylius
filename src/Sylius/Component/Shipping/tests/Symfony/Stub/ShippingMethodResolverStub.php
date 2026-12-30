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

namespace Tests\Sylius\Shipping\Symfony\Stub;

use Sylius\Shipping\Attribute\AsShippingMethodResolver;
use Sylius\Shipping\Model\ShippingSubjectInterface;
use Sylius\Shipping\Resolver\ShippingMethodsResolverInterface;

#[AsShippingMethodResolver(type: 'test', label: 'Test', priority: 10)]
final class ShippingMethodResolverStub implements ShippingMethodsResolverInterface
{
    public function getSupportedMethods(ShippingSubjectInterface $subject): array
    {
        return [];
    }

    public function supports(ShippingSubjectInterface $subject): bool
    {
        return true;
    }
}
