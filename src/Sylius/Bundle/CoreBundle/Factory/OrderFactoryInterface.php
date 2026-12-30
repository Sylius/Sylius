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

namespace Sylius\Bundle\CoreBundle\Factory;

interface_exists(\Sylius\Core\Factory\OrderFactoryInterface::class);

if (false) {
    /**
     * @deprecated since Sylius 2.4, use "\Sylius\Core\Factory\OrderFactoryInterface" instead.
     *
     * @template T of \Sylius\Resource\Model\ResourceInterface
     *
     * @extends \Sylius\Core\Factory\OrderFactoryInterface<T>
     */
    interface OrderFactoryInterface extends \Sylius\Core\Factory\OrderFactoryInterface
    {
    }
}
