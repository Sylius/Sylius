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

namespace Sylius\Order\Remover;

interface ExpiredCartsRemoverInterface
{
    public function remove(): void;
}

if (!interface_exists(\Sylius\Component\Order\Remover\ExpiredCartsRemoverInterface::class, false)) {
    class_alias(ExpiredCartsRemoverInterface::class, \Sylius\Component\Order\Remover\ExpiredCartsRemoverInterface::class);
}
