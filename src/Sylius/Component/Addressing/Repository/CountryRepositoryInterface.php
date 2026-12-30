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

namespace Sylius\Component\Addressing\Repository;

interface_exists(\Sylius\Addressing\Repository\CountryRepositoryInterface::class);

if (false) {
    /**
     * @deprecated since Sylius 2.4, use "\Sylius\Addressing\Repository\CountryRepositoryInterface" instead.
     *
     * @template T of \Sylius\Addressing\Model\CountryInterface
     *
     * @extends \Sylius\Addressing\Repository\CountryRepositoryInterface<T>
     */
    interface CountryRepositoryInterface extends \Sylius\Addressing\Repository\CountryRepositoryInterface
    {
    }
}
