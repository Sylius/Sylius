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

class_exists(\Sylius\Channel\Factory\ChannelFactory::class);

if (false) {
    /**
     * @deprecated since Sylius 2.4, use "\Sylius\Channel\Factory\ChannelFactory" instead.
     *
     * @template T of \Sylius\Channel\Model\ChannelInterface
     *
     * @extends \Sylius\Channel\Factory\ChannelFactory<T>
     */
    final class ChannelFactory extends \Sylius\Channel\Factory\ChannelFactory
    {
    }
}
