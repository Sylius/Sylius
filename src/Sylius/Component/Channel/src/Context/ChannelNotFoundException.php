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

namespace Sylius\Channel\Context;

class ChannelNotFoundException extends \RuntimeException
{
    public function __construct(?string $message = null, ?\Throwable $previousException = null)
    {
        parent::__construct(
            $message ?? 'Channel could not be found! Tip: You can use the Web Debug Toolbar to switch between channels in development.',
            0,
            $previousException,
        );
    }
}

if (!class_exists(\Sylius\Component\Channel\Context\ChannelNotFoundException::class, false)) {
    class_alias(ChannelNotFoundException::class, \Sylius\Component\Channel\Context\ChannelNotFoundException::class);
}
