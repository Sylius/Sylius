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

namespace Sylius\Component\Channel\Factory;

interface_exists(\Sylius\Channel\Factory\ChannelFactoryInterface::class);

if (false) {
    /**
     * @deprecated since Sylius 2.4, use "\Sylius\Channel\Factory\ChannelFactoryInterface" instead.
     *
     * @template T of \Sylius\Channel\Model\ChannelInterface
     *
     * @extends \Sylius\Channel\Factory\ChannelFactoryInterface<T>
     */
    interface ChannelFactoryInterface extends \Sylius\Channel\Factory\ChannelFactoryInterface
    {
    }
}
