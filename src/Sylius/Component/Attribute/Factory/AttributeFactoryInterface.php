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

namespace Sylius\Component\Attribute\Factory;

interface_exists(\Sylius\Attribute\Factory\AttributeFactoryInterface::class);

if (false) {
    /**
     * @deprecated since Sylius 2.4, use "\Sylius\Attribute\Factory\AttributeFactoryInterface" instead.
     *
     * @template T of \Sylius\Attribute\Model\AttributeInterface
     *
     * @extends \Sylius\Attribute\Factory\AttributeFactoryInterface<T>
     */
    interface AttributeFactoryInterface extends \Sylius\Attribute\Factory\AttributeFactoryInterface
    {
    }
}
