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

namespace Sylius\Core\Factory;

use Sylius\Core\Model\ChannelInterface;
use Sylius\Core\Model\CustomerInterface;
use Sylius\Core\Model\OrderInterface;
use Sylius\Resource\Factory\FactoryInterface;
use Sylius\Resource\Model\ResourceInterface;

/**
 * @template T of ResourceInterface
 *
 * @extends FactoryInterface<T>
 */
interface OrderFactoryInterface extends FactoryInterface
{
    public function createNewCart(
        ChannelInterface $channel,
        ?CustomerInterface $customer,
        string $localeCode,
        ?string $tokenValue = null,
    ): OrderInterface;
}

if (!interface_exists(\Sylius\Bundle\CoreBundle\Factory\OrderFactoryInterface::class, false)) {
    class_alias(OrderFactoryInterface::class, \Sylius\Bundle\CoreBundle\Factory\OrderFactoryInterface::class);
}
