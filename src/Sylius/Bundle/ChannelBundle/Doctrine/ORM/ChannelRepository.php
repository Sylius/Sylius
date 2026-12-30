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

namespace Sylius\Bundle\ChannelBundle\Doctrine\ORM;

class_exists(\Sylius\Channel\Doctrine\ORM\ChannelRepository::class);

if (false) {
    /**
     * @deprecated since Sylius 2.4, use "\Sylius\Channel\Doctrine\ORM\ChannelRepository" instead.
     *
     * @template T of \Sylius\Channel\Model\ChannelInterface
     *
     * @extends \Sylius\Channel\Doctrine\ORM\ChannelRepository<T>
     */
    class ChannelRepository extends \Sylius\Channel\Doctrine\ORM\ChannelRepository
    {
    }
}
