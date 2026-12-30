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

namespace Sylius\Core\Updater;

interface UnpaidOrdersStateUpdaterInterface
{
    public function cancel(): void;
}

if (!interface_exists(\Sylius\Component\Core\Updater\UnpaidOrdersStateUpdaterInterface::class, false)) {
    class_alias(UnpaidOrdersStateUpdaterInterface::class, \Sylius\Component\Core\Updater\UnpaidOrdersStateUpdaterInterface::class);
}
