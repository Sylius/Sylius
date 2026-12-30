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

namespace Sylius\Component\Channel\Repository;

interface_exists(\Sylius\Channel\Repository\ChannelRepositoryInterface::class);

if (false) {
    /**
     * @deprecated since Sylius 2.4, use "\Sylius\Channel\Repository\ChannelRepositoryInterface" instead.
     *
     * @template T of \Sylius\Channel\Model\ChannelInterface
     *
     * @extends \Sylius\Channel\Repository\ChannelRepositoryInterface<T>
     */
    interface ChannelRepositoryInterface extends \Sylius\Channel\Repository\ChannelRepositoryInterface
    {
    }
}
