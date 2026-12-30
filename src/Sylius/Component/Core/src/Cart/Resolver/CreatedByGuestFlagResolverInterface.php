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

namespace Sylius\Core\Cart\Resolver;

interface CreatedByGuestFlagResolverInterface
{
    public function resolveFlag(): bool;
}

if (!interface_exists(\Sylius\Component\Core\Cart\Resolver\CreatedByGuestFlagResolverInterface::class, false)) {
    class_alias(CreatedByGuestFlagResolverInterface::class, \Sylius\Component\Core\Cart\Resolver\CreatedByGuestFlagResolverInterface::class);
}
