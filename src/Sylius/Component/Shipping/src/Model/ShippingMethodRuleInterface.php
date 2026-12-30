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

namespace Sylius\Shipping\Model;

use Sylius\Resource\Model\ResourceInterface;

interface ShippingMethodRuleInterface extends ResourceInterface, ConfigurableShippingMethodElementInterface
{
    public function setType(?string $type): void;

    /** @param array<string, mixed> $configuration */
    public function setConfiguration(array $configuration): void;

    public function setShippingMethod(?ShippingMethodInterface $shippingMethod): void;
}

if (!interface_exists(\Sylius\Component\Shipping\Model\ShippingMethodRuleInterface::class, false)) {
    class_alias(ShippingMethodRuleInterface::class, \Sylius\Component\Shipping\Model\ShippingMethodRuleInterface::class);
}
