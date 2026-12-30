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

namespace Sylius\Component\Channel\Context;

class_exists(\Sylius\Channel\Context\CachedPerRequestChannelContext::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Channel\Context\CachedPerRequestChannelContext" instead. */
    final class CachedPerRequestChannelContext extends \Sylius\Channel\Context\CachedPerRequestChannelContext
    {
    }
}
