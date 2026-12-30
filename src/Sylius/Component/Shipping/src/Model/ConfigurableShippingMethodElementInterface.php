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

interface ConfigurableShippingMethodElementInterface extends ResourceInterface
{
    public function getType(): ?string;

    /** @return array<string, mixed> */
    public function getConfiguration(): array;

    public function getShippingMethod(): ?ShippingMethodInterface;
}

if (!interface_exists(\Sylius\Component\Shipping\Model\ConfigurableShippingMethodElementInterface::class, false)) {
    class_alias(ConfigurableShippingMethodElementInterface::class, \Sylius\Component\Shipping\Model\ConfigurableShippingMethodElementInterface::class);
}
