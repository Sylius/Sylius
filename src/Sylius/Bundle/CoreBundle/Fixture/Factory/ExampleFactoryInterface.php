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

namespace Sylius\Bundle\CoreBundle\Fixture\Factory;

interface_exists(\Sylius\Core\Fixture\Factory\ExampleFactoryInterface::class);

if (false) {
    /**
     * @deprecated since Sylius 2.4, use "\Sylius\Core\Fixture\Factory\ExampleFactoryInterface" instead.
     *
     * @template T of \Sylius\Resource\Model\ResourceInterface
     *
     * @extends \Sylius\Core\Fixture\Factory\ExampleFactoryInterface<T>
     */
    interface ExampleFactoryInterface extends \Sylius\Core\Fixture\Factory\ExampleFactoryInterface
    {
    }
}
