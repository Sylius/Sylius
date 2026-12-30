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

namespace Sylius\Channel\Symfony\DependencyInjection\Compiler;

use Sylius\Bundle\ResourceBundle\DependencyInjection\Compiler\PrioritizedCompositeServicePass;

final class CompositeRequestResolverPass extends PrioritizedCompositeServicePass
{
    public function __construct()
    {
        parent::__construct(
            'sylius.context.channel.request_based.resolver',
            'sylius.context.channel.request_based.resolver.composite',
            'sylius.context.channel.request_based.resolver',
            'addResolver',
        );
    }
}

if (!class_exists(\Sylius\Bundle\ChannelBundle\DependencyInjection\Compiler\CompositeRequestResolverPass::class, false)) {
    class_alias(CompositeRequestResolverPass::class, \Sylius\Bundle\ChannelBundle\DependencyInjection\Compiler\CompositeRequestResolverPass::class);
}
