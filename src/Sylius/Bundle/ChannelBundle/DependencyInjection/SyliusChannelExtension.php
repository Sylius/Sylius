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

namespace Sylius\Bundle\ChannelBundle\DependencyInjection;

class_exists(\Sylius\Channel\Symfony\DependencyInjection\SyliusChannelExtension::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Channel\Symfony\DependencyInjection\SyliusChannelExtension" instead. */
    final class SyliusChannelExtension extends \Sylius\Channel\Symfony\DependencyInjection\SyliusChannelExtension
    {
    }
}
