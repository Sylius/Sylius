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

namespace Sylius\Bundle\ChannelBundle\Attribute;

class_exists(\Sylius\Channel\Attribute\AsRequestBasedChannelResolver::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Channel\Attribute\AsRequestBasedChannelResolver" instead. */
    final class AsRequestBasedChannelResolver extends \Sylius\Channel\Attribute\AsRequestBasedChannelResolver
    {
    }
}
