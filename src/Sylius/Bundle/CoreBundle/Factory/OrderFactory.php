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

class_exists(\Sylius\Core\Factory\OrderFactory::class);

if (false) {
    /**
     * @deprecated since Sylius 2.4, use "\Sylius\Core\Factory\OrderFactory" instead.
     *
     * @template T of \Sylius\Core\Model\OrderInterface
     *
     * @extends \Sylius\Core\Factory\OrderFactory<T>
     */
    final class OrderFactory extends \Sylius\Core\Factory\OrderFactory
    {
    }
}
