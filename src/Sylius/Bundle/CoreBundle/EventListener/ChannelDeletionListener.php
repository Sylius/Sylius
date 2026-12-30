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

namespace Sylius\Bundle\CoreBundle\EventListener;

class_exists(\Sylius\Core\Doctrine\EventListener\ChannelDeletionListener::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Core\Doctrine\EventListener\ChannelDeletionListener" instead. */
    final readonly class ChannelDeletionListener extends \Sylius\Core\Doctrine\EventListener\ChannelDeletionListener
    {
    }
}
