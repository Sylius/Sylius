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

use Symfony\Component\HttpFoundation\Request;

interface FakeChannelCodeProviderInterface
{
    public function getCode(Request $request): ?string;
}

if (!interface_exists(\Sylius\Bundle\ChannelBundle\Context\FakeChannel\FakeChannelCodeProviderInterface::class, false)) {
    class_alias(FakeChannelCodeProviderInterface::class, \Sylius\Bundle\ChannelBundle\Context\FakeChannel\FakeChannelCodeProviderInterface::class);
}
