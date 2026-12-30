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

namespace Sylius\Core\Test\Services;

interface DefaultChannelFactoryInterface
{
    /** @return array<string, mixed> */
    public function create(
        ?string $code = null,
        ?string $name = null,
        ?string $currencyCode = null,
        ?string $localeCode = null,
    ): array;
}

if (!interface_exists(\Sylius\Component\Core\Test\Services\DefaultChannelFactoryInterface::class, false)) {
    class_alias(DefaultChannelFactoryInterface::class, \Sylius\Component\Core\Test\Services\DefaultChannelFactoryInterface::class);
}
