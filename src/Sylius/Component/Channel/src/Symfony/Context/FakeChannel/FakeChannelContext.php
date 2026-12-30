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

namespace Sylius\Channel\Symfony\Context\FakeChannel;

use Sylius\Channel\Context\ChannelContextInterface;
use Sylius\Channel\Context\ChannelNotFoundException;
use Sylius\Channel\Model\ChannelInterface;
use Sylius\Channel\Repository\ChannelRepositoryInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;

final class FakeChannelContext implements ChannelContextInterface
{
    public function __construct(
        private FakeChannelCodeProviderInterface $fakeChannelCodeProvider,
        private ChannelRepositoryInterface $channelRepository,
        private RequestStack $requestStack,
    ) {
    }

    public function getChannel(): ChannelInterface
    {
        $fakeChannelCode = $this->fakeChannelCodeProvider->getCode($this->getMainRequest());

        if (null === $fakeChannelCode) {
            throw new ChannelNotFoundException();
        }

        $channel = $this->channelRepository->findOneByCode($fakeChannelCode);

        if (null === $channel) {
            throw new ChannelNotFoundException();
        }

        return $channel;
    }

    /**
     * @throws ChannelNotFoundException
     */
    private function getMainRequest(): Request
    {
        $mainRequest = $this->requestStack->getMainRequest();
        if (null === $mainRequest) {
            throw new ChannelNotFoundException();
        }

        return $mainRequest;
    }
}

if (!class_exists(\Sylius\Bundle\ChannelBundle\Context\FakeChannel\FakeChannelContext::class, false)) {
    class_alias(FakeChannelContext::class, \Sylius\Bundle\ChannelBundle\Context\FakeChannel\FakeChannelContext::class);
}
