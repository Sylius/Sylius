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

namespace Tests\Sylius\Channel\Symfony\Stub;

use Sylius\Channel\Attribute\AsRequestBasedChannelResolver;
use Sylius\Channel\Context\RequestBased\RequestResolverInterface;
use Sylius\Channel\Model\ChannelInterface;
use Symfony\Component\HttpFoundation\Request;

#[AsRequestBasedChannelResolver(priority: 20)]
final class RequestBestChannelResolverStub implements RequestResolverInterface
{
    public function findChannel(Request $request): ?ChannelInterface
    {
        return null;
    }
}
