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

namespace Sylius\Channel\Context\RequestBased;

use Sylius\Channel\Model\ChannelInterface;
use Symfony\Component\HttpFoundation\Request;

interface RequestResolverInterface
{
    public function findChannel(Request $request): ?ChannelInterface;
}

if (!interface_exists(\Sylius\Component\Channel\Context\RequestBased\RequestResolverInterface::class, false)) {
    class_alias(RequestResolverInterface::class, \Sylius\Component\Channel\Context\RequestBased\RequestResolverInterface::class);
}
