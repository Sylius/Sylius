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

namespace Sylius\Component\Attribute\Repository;

interface_exists(\Sylius\Attribute\Repository\AttributeRepositoryInterface::class);

if (false) {
    /**
     * @deprecated since Sylius 2.4, use "\Sylius\Attribute\Repository\AttributeRepositoryInterface" instead.
     *
     * @template T of \Sylius\Attribute\Model\AttributeInterface
     *
     * @extends \Sylius\Attribute\Repository\AttributeRepositoryInterface<T>
     */
    interface AttributeRepositoryInterface extends \Sylius\Attribute\Repository\AttributeRepositoryInterface
    {
    }
}
