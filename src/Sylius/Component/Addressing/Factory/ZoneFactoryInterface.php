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

namespace Sylius\Component\Addressing\Factory;

interface_exists(\Sylius\Addressing\Factory\ZoneFactoryInterface::class);

if (false) {
    /**
     * @deprecated since Sylius 2.4, use "\Sylius\Addressing\Factory\ZoneFactoryInterface" instead.
     *
     * @template T of \Sylius\Addressing\Model\ZoneInterface
     *
     * @extends \Sylius\Addressing\Factory\ZoneFactoryInterface<T>
     */
    interface ZoneFactoryInterface extends \Sylius\Addressing\Factory\ZoneFactoryInterface
    {
    }
}
