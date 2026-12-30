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

namespace Sylius\Bundle\CoreBundle\ShippingMethod\Updater;

class_exists(\Sylius\Core\ShippingMethod\Updater\ShippingMethodUpdater::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Core\ShippingMethod\Updater\ShippingMethodUpdater" instead. */
    readonly class ShippingMethodUpdater extends \Sylius\Core\ShippingMethod\Updater\ShippingMethodUpdater
    {
    }
}
