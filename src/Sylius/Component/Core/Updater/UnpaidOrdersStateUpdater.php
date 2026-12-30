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

namespace Sylius\Component\Core\Updater;

class_exists(\Sylius\Core\Updater\UnpaidOrdersStateUpdater::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Core\Updater\UnpaidOrdersStateUpdater" instead. */
    final class UnpaidOrdersStateUpdater extends \Sylius\Core\Updater\UnpaidOrdersStateUpdater
    {
    }
}
