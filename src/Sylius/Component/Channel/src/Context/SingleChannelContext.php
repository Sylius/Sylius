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

use Sylius\Channel\Model\ChannelInterface;
use Sylius\Channel\Repository\ChannelRepositoryInterface;

final class SingleChannelContext implements ChannelContextInterface
{
    public function __construct(private ChannelRepositoryInterface $channelRepository)
    {
    }

    public function getChannel(): ChannelInterface
    {
        $channelsCount = $this->channelRepository->countAll();

        if (1 !== $channelsCount) {
            throw new ChannelNotFoundException();
        }

        /** @var ChannelInterface $channel */
        $channel = $this->channelRepository->findOneBy([]);

        return $channel;
    }
}

if (!class_exists(\Sylius\Component\Channel\Context\SingleChannelContext::class, false)) {
    class_alias(SingleChannelContext::class, \Sylius\Component\Channel\Context\SingleChannelContext::class);
}
